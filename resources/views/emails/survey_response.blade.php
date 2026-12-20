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
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e7e5e4;">
                    <!-- ترويسة -->
                    <tr>
                        <td style="background-color:#0b3b37;padding:22px 24px;color:#ffffff;text-align:right;">
                            <div style="font-size:12px;color:#fcd34d;font-weight:bold;margin-bottom:4px;">حركة البناء الوطني &bull; ولاية أدرار</div>
                            <div style="font-size:18px;font-weight:bold;">تم استلام مشاركة جديدة في الاستبيان</div>
                        </td>
                    </tr>

                    <!-- بيانات المشارك -->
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

                    <!-- الإجابات -->
                    <tr>
                        <td style="padding:12px 24px 20px;">
                            <div style="font-size:15px;font-weight:bold;color:#0b3b37;margin-bottom:10px;">إجابات المشارك:</div>
                            @foreach ($questions as $q)
                                @php
                                    $ans = $response->answers[$q['key']] ?? null;
                                    if (is_array($ans)) {
                                        $ans = implode('، ', $ans);
                                    }
                                    $ansText = trim((string) $ans);
                                @endphp
                                <div style="margin-bottom:12px;padding:12px 14px;border:1px solid #e7e5e4;border-right:4px solid {{ $q['key'] === 'positives' ? '#059669' : ($q['key'] === 'negatives' ? '#e11d48' : ($q['key'] === 'notes' ? '#0f766e' : '#d97706')) }};border-radius:10px;background-color:#ffffff;">
                                    <div style="font-size:13px;font-weight:bold;color:#13312f;margin-bottom:6px;">{{ $q['title'] }}</div>
                                    <div style="font-size:13px;line-height:1.7;color:#44403c;white-space:pre-line;">{{ $ansText !== '' ? $ansText : '— (لم يتم الإدخال)' }}</div>
                                </div>
                            @endforeach
                        </td>
                    </tr>

                    <!-- زر لوحة النتائج -->
                    <tr>
                        <td style="padding:0 24px 24px;text-align:center;">
                            <a href="{{ route('survey.results') }}" style="display:inline-block;background-color:#0f766e;color:#ffffff;text-decoration:none;padding:11px 24px;border-radius:10px;font-size:13px;font-weight:bold;">
                                عرض جميع النتائج على السيرفر
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
