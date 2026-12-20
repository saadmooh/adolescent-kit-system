<?php

namespace App\Http\Controllers;

use App\Mail\SurveyResponseSubmitted;
use App\Models\SurveyResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SurveyController extends Controller
{
    public function index(): View
    {
        $communes = config('adrar_survey.communes', []);
        $questions = config('adrar_survey.questions', []);
        $ageConfig = config('adrar_survey.age', ['min' => 10, 'max' => 100]);

        $dairas = collect($communes)->pluck('daira')->unique()->values()->all();

        return view('survey.index', compact('communes', 'questions', 'ageConfig', 'dairas'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $communes = collect(config('adrar_survey.communes', []));
        $questions = config('adrar_survey.questions', []);
        $ageMin = (int) config('adrar_survey.age.min', 10);
        $ageMax = (int) config('adrar_survey.age.max', 100);

        $rules = [
            'commune_code' => [
                'required',
                'string',
                Rule::in($communes->pluck('code')->all()),
            ],
            'gender' => [
                'required',
                'string',
                Rule::in(['male', 'female']),
            ],
            'age' => [
                'required',
                'integer',
                "min:{$ageMin}",
                "max:{$ageMax}",
            ],
            'answers' => ['nullable', 'array'],
        ];

        $attributes = [
            'commune_code' => 'البلدية',
            'gender' => 'الجنس',
            'age' => 'العمر',
        ];

        $messages = [
            'commune_code.required' => 'يرجى اختيار البلدية من ولاية أدرار.',
            'commune_code.in' => 'البلدية المختارة غير صالحة ضمن بلديات ولاية أدرار.',
            'gender.required' => 'يرجى اختيار الجنس (ذكر أو أنثى).',
            'gender.in' => 'القيمة المختارة للجنس غير صالحة.',
            'age.required' => 'يرجى إدخال العمر.',
            'age.integer' => 'يجب أن يكون العمر رقماً صحيحاً.',
            'age.min' => "يجب أن لا يقل العمر عن {$ageMin} سنوات.",
            'age.max' => "يجب أن لا يتجاوز العمر {$ageMax} سنة.",
            'required' => 'هذا السؤال إلزامي: :attribute',
            'answers.*.min' => 'يرجى اختيار إجابة واحدة على الأقل.',
        ];

        foreach ($questions as $question) {
            $key = $question['key'];
            $path = "answers.{$key}";
            $required = ! empty($question['required']);
            $attributes[$path] = $question['title'];

            switch ($question['type']) {
                case 'scale':
                    $rules[$path] = [$required ? 'required' : 'nullable', 'integer', 'between:1,5'];
                    break;

                case 'single':
                    $rules[$path] = [
                        $required ? 'required' : 'nullable',
                        'string',
                        Rule::in($question['options'] ?? []),
                    ];
                    break;

                case 'multiple':
                    $rules[$path] = [$required ? 'required' : 'nullable', 'array', $required ? 'min:1' : 'min:0'];
                    $rules["{$path}.*"] = ['string', Rule::in($question['options'] ?? [])];
                    break;

                case 'text':
                default:
                    $rules[$path] = [$required ? 'required' : 'nullable', 'string', 'max:2000'];
                    break;
            }
        }

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'يرجى التحقق من الحقول المطلوبة.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();
        $commune = $communes->firstWhere('code', $validated['commune_code']);

        // ترتيب وتنظيف الإجابات حسب تعريف الأسئلة
        $cleanAnswers = [];
        $rawAnswers = $validated['answers'] ?? [];
        foreach ($questions as $question) {
            $key = $question['key'];
            $cleanAnswers[$key] = $rawAnswers[$key] ?? ($question['type'] === 'multiple' ? [] : null);
        }

        $referenceCode = $this->generateReferenceCode();

        $record = SurveyResponse::create([
            'reference_code' => $referenceCode,
            'commune_code' => $commune['code'],
            'commune_name' => $commune['name'],
            'daira_name' => $commune['daira'],
            'age' => (int) $validated['age'],
            'gender' => $validated['gender'],
            'answers' => $cleanAnswers,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
        ]);

        // إرسال إشعار بالإجابات إلى البريد الإلكتروني المحدد دون تعطيل حفظ البيانات
        $notifyEmail = trim((string) config('adrar_survey.notify_email', ''));
        if ($notifyEmail !== '') {
            try {
                Mail::to($notifyEmail)->send(new SurveyResponseSubmitted($record, $questions));
            } catch (\Throwable $e) {
                Log::error('Failed to send survey notification email', [
                    'reference_code' => $record->reference_code,
                    'to' => $notifyEmail,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل إجاباتك بنجاح وحفظها على السيرفر.',
                'reference_code' => $record->reference_code,
                'commune_name' => $record->commune_name,
                'daira_name' => $record->daira_name,
                'age' => $record->age,
                'gender' => $record->gender,
                'gender_label' => $record->gender_label,
                'submitted_at' => $record->created_at?->format('Y-m-d H:i'),
            ], 201);
        }

        return redirect()->route('survey.index')->with('survey_success', [
            'reference_code' => $record->reference_code,
            'commune_name' => $record->commune_name,
            'age' => $record->age,
        ]);
    }

    public function results(Request $request): View
    {
        $communes = config('adrar_survey.communes', []);
        $questions = config('adrar_survey.questions', []);

        $query = SurveyResponse::query();

        if ($communeFilter = $request->query('commune')) {
            $query->where('commune_code', $communeFilter);
        }

        $totalResponses = (clone $query)->count();
        $averageAge = $totalResponses > 0 ? round((clone $query)->avg('age'), 1) : 0;
        $coveredCommunes = (clone $query)->distinct('commune_code')->count('commune_code');
        $maleCount = (clone $query)->where('gender', 'male')->count();
        $femaleCount = (clone $query)->where('gender', 'female')->count();

        $byCommune = (clone $query)
            ->select('commune_code', 'commune_name', 'daira_name', DB::raw('COUNT(*) as total'))
            ->groupBy('commune_code', 'commune_name', 'daira_name')
            ->orderByDesc('total')
            ->get();

        $allResponses = (clone $query)->latest()->get(['id', 'answers', 'age']);

        $questionStats = [];
        foreach ($questions as $question) {
            $key = $question['key'];
            $stat = [
                'question' => $question,
                'counts' => [],
                'average' => null,
                'answered_count' => 0,
            ];

            if ($question['type'] === 'scale') {
                $sum = 0;
                $counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                foreach ($allResponses as $resp) {
                    $val = $resp->answers[$key] ?? null;
                    if (is_numeric($val) && isset($counts[(int) $val])) {
                        $counts[(int) $val]++;
                        $sum += (int) $val;
                        $stat['answered_count']++;
                    }
                }
                $stat['counts'] = $counts;
                $stat['average'] = $stat['answered_count'] > 0 ? round($sum / $stat['answered_count'], 2) : null;
            } elseif ($question['type'] === 'single') {
                $counts = array_fill_keys($question['options'] ?? [], 0);
                foreach ($allResponses as $resp) {
                    $val = $resp->answers[$key] ?? null;
                    if (is_string($val) && array_key_exists($val, $counts)) {
                        $counts[$val]++;
                        $stat['answered_count']++;
                    }
                }
                $stat['counts'] = $counts;
            } elseif ($question['type'] === 'multiple') {
                $counts = array_fill_keys($question['options'] ?? [], 0);
                foreach ($allResponses as $resp) {
                    $vals = $resp->answers[$key] ?? [];
                    if (is_array($vals) && count($vals) > 0) {
                        $stat['answered_count']++;
                        foreach ($vals as $v) {
                            if (array_key_exists($v, $counts)) {
                                $counts[$v]++;
                            }
                        }
                    }
                }
                $stat['counts'] = $counts;
            } else {
                foreach ($allResponses as $resp) {
                    $val = trim((string) ($resp->answers[$key] ?? ''));
                    if ($val !== '') {
                        $stat['answered_count']++;
                    }
                }
            }

            $questionStats[] = $stat;
        }

        $responses = (clone $query)->latest()->paginate(20)->withQueryString();

        return view('survey.results', compact(
            'communes',
            'questions',
            'communeFilter',
            'totalResponses',
            'averageAge',
            'coveredCommunes',
            'maleCount',
            'femaleCount',
            'byCommune',
            'questionStats',
            'responses'
        ));
    }

    public function show(SurveyResponse $response): View
    {
        $questions = config('adrar_survey.questions', []);

        return view('survey.show', compact('response', 'questions'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $questions = config('adrar_survey.questions', []);
        $filename = 'adrar-survey-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $query = SurveyResponse::query()->latest();
        if ($communeFilter = $request->query('commune')) {
            $query->where('commune_code', $communeFilter);
        }

        return response()->streamDownload(function () use ($query, $questions) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM لكي تظهر العربية بشكل سليم في Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            $headerRow = ['الرقم المرجعي', 'البلدية', 'الدائرة', 'الجنس', 'العمر', 'تاريخ الإرسال'];
            foreach ($questions as $q) {
                $headerRow[] = $q['title'];
            }
            fputcsv($handle, $headerRow);

            $query->chunk(200, function ($rows) use ($handle, $questions) {
                foreach ($rows as $row) {
                    $line = [
                        $row->reference_code,
                        $row->commune_name,
                        $row->daira_name,
                        $row->gender_label,
                        $row->age,
                        $row->created_at?->format('Y-m-d H:i:s'),
                    ];
                    foreach ($questions as $q) {
                        $val = $row->answers[$q['key']] ?? '';
                        if (is_array($val)) {
                            $val = implode(' | ', $val);
                        }
                        $line[] = (string) $val;
                    }
                    fputcsv($handle, $line);
                }
            });

            fclose($handle);
        }, $filename, $headers);
    }

    private function generateReferenceCode(): string
    {
        $year = now()->format('Y');
        do {
            $code = 'ADR-' . $year . '-' . Str::upper(Str::random(6));
        } while (SurveyResponse::where('reference_code', $code)->exists());

        return $code;
    }
}
