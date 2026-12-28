<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مشاركة جديدة في الاستبيان</title>
</head>
<body style="margin:0;padding:0;background-color:#faf6f0;font-family:Tahoma,Arial,sans-serif;color:#13312f;direction:rtl;text-align:right;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#faf6f0;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="640" cellspacing="0" cellpadding="0" style="max-width:640px;width:100%;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e7e5e4;">
                    <tr>
                        <td style="background-color:#0b3b37;padding:22px 24px;color:#ffffff;text-align:right;">
                            <div style="font-size:12px;color:#fcd34d;font-weight:bold;margin-bottom:4px;">حركة البناء الوطني &bull; ولاية أدرار</div>
                            <div style="font-size:18px;font-weight:bold;">تم استلام مشاركة جديدة في الاستبيان</div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 24px 8px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="background-color:#f5f5f4;border-radius:12px;font-size:13px;">
                                <tr>
                                    <td style="color:#78716c;width:32%;">الرقم المرجعي:</td>
                                    <td style="font-weight:bold;color:#0f766e;direction:ltr;text-align:right;">{{ $response->reference_code }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#78716c;">البلدية / الدائرة:</td>
                                    <td style="font-weight:bold;">{{ $response->commune_name }} (دائرة {{ $response->daira_name }})</td>
                                </tr>
                                <tr>
                                    <td style="color:#78716c;">الجنس:</td>
                                    <td style="font-weight:bold;">{{ $response->gender_label }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#78716c;">العمر:</td>
                                    <td style="font-weight:bold;">{{ $response->age }} سنة</td>
                                </tr>
                                <tr>
                                    <td style="color:#78716c;">تاريخ الإرسال:</td>
                                    <td style="font-weight:bold;direction:ltr;text-align:right;">{{ $response->created_at?->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    @php
                        $grouped = collect($questions)->groupBy(fn ($q) => $q['section'] ?? 'الأسئلة');
                    @endphp

                    <tr>
                        <td style="padding:12px 24px 20px;">
                            @foreach ($grouped as $sectionName => $items)
                                <div style="margin-top:14px;border:1px solid #e7e5e4;border-radius:10px;overflow:hidden;">
                                    <div style="background-color:#0f4c46;color:#ffffff;padding:8px 12px;font-size:13px;font-weight:bold;">
                                        {{ $sectionName }}
                                    </div>
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="font-size:12px;border-collapse:collapse;">
                                        @foreach ($items as $q)
                                            @php
                                                $ans = $response->answers[$q['key']] ?? null;
                                                if (is_array($ans)) {
                                                    $ans = implode('، ', $ans);
                                                }
                                                $ansText = trim((string) $ans);
                                                $color = match ($ansText) {
                                                    'ممتاز' => '#047857',
                                                    'جيد' => '#0f766e',
                                                    'متوسط' => '#b45309',
                                                    'دون المتوسط' => '#c2410c',
                                                    'غير مرض' => '#be123c',
                                                    default => '#44403c',
                                                };
                                            @endphp
                                            <tr style="border-top:1px solid #f5f5f4;">
                                                @if ($q['type'] === 'text')
                                                    <td colspan="2" style="padding:10px 12px;">
                                                        <div style="font-weight:bold;color:#13312f;margin-bottom:4px;">{{ $q['title'] }}</div>
                                                        <div style="color:#44403c;line-height:1.7;white-space:pre-line;">{{ $ansText !== '' ? $ansText : '— (لم يتم الإدخال)' }}</div>
                                                    </td>
                                                @else
                                                    <td style="color:#292524;padding:8px 12px;">{{ $q['title'] }}</td>
                                                    <td style="font-weight:bold;color:{{ $color }};white-space:nowrap;text-align:left;padding:8px 12px;">
                                                        {{ $ansText !== '' ? $ansText : '—' }}
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            @endforeach
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 24px 24px;text-align:center;">
                            <a href="{{ route('survey.show', $response) }}" style="display:inline-block;background-color:#d97706;color:#ffffff;text-decoration:none;padding:11px 22px;border-radius:10px;font-size:13px;font-weight:bold;margin:4px;">
                                فتح تفاصيل المشاركة
                            </a>
                            <a href="{{ route('survey.results') }}" style="display:inline-block;background-color:#0f766e;color:#ffffff;text-decoration:none;padding:11px 22px;border-radius:10px;font-size:13px;font-weight:bold;margin:4px;">
                                عرض جميع النتائج
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
