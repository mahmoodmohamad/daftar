@php
    $projects = [
        [
            'name' => 'دفتر',
            'slug' => 'daftar',
            'tagline' => 'تطبيق واحد لكل تفاصيل يومك',
            'body' => 'دفتر شخصي كامل في تطبيق لارفيل واحد: مصروفات بتصنيفات وميزانية شهرية، ملاحظات، تذكيرات، قائمة كتب، بنك أفكار فيديو، متابعة تقديمات وظائف، عادات بسلسلة أيام، اشتراكات بتواريخ تجديد، وطلبات البيت اللي بتتحوّل مصروف بضغطة. عربي RTL من الأول، بيتثبت على الموبايل كتطبيق، وفيه API جاهز.',
            'tech' => ['Laravel', 'PHP', 'MySQL', 'Blade', 'PWA', 'Sanctum API'],
            'repo' => 'https://github.com/mahmoodmohamad/daftar',
            'live' => 'https://daftar-app.freedev.app',
            'meta' => '١١ موديول · ٩٨ اختبار · CI',
        ],
        [
            'name' => 'سوق',
            'slug' => 'souq',
            'tagline' => 'متجر إلكتروني من الكتالوج للوحة التحكم',
            'body' => 'متجر إلكتروني بلارفيل: كتالوج بمنتجات ومتغيرات ومخزون منفصل لكل مقاس، سلة وكوبونات وشحن وضريبة، أوردرات بحالاتها والمخزون بيرجع لو الأوردر اتلغى، لوحة تحكم، وAPI. بوابة الدفع بواجهة قابلة للتبديل (Paymob متكامل بالكود ومحتاج مفاتيح للتشغيل اللايف).',
            'tech' => ['Laravel', 'PHP', 'MySQL', 'Blade', 'Sanctum API'],
            'repo' => 'https://github.com/mahmoodmohamad/souq',
            'live' => null,
            'meta' => '٥٢ اختبار · CI',
        ],
        [
            'name' => 'فَوْتَرة',
            'slug' => 'fawtara',
            'tagline' => 'فاتورة إلكترونية متوافقة',
            'body' => 'إصدار فاتورة متوافقة مع منظومة الفاتورة الإلكترونية المصرية (قرار ٣٢٣/٢٠٢٢) بدل ما تتكتب بإيدك أو تدفع لنظام محاسبة كامل. عربي RTL.',
            'tech' => ['Laravel', 'PHP', 'Blade'],
            'repo' => 'https://github.com/mahmoodmohamad/fawtara',
            'live' => null,
            'meta' => '٢٠ اختبار',
            'private' => true,
        ],
        [
            'name' => 'دفتر الآجل',
            'slug' => 'daftar-ajal',
            'tagline' => 'حسابات المحلات بالآجل',
            'body' => 'مين عليه كام: حسابات العملاء اللي بياخدوا بالآجل، بدل الدفتر الورقي اللي بيضيع. عربي RTL.',
            'tech' => ['Laravel', 'PHP', 'Blade'],
            'repo' => 'https://github.com/mahmoodmohamad/daftar-ajal',
            'live' => null,
            'meta' => '١٣ اختبار',
            'private' => true,
        ],
        [
            'name' => 'حاضر',
            'slug' => 'hadir-clinic',
            'tagline' => 'مواعيد العيادة',
            'body' => 'حجز ومتابعة مواعيد المرضى في العيادة. عربي RTL.',
            'tech' => ['Laravel', 'PHP', 'Blade'],
            'repo' => 'https://github.com/mahmoodmohamad/hadir-clinic',
            'live' => null,
            'meta' => '١٦ اختبار',
            'private' => true,
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f766e">
    <title>المشاريع — دفتر</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#f5f5f4;color:#292524;font-family:"Segoe UI",Tahoma,system-ui,-apple-system,sans-serif;line-height:1.7}
        a{color:#0f766e;text-decoration:none}
        .wrap{max-width:1000px;margin:0 auto;padding:0 20px}
        .top{border-bottom:1px solid #e7e5e4;background:#fff}
        .top-in{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 0}
        .brand{display:flex;align-items:center;gap:10px}
        .logo{display:grid;place-items:center;width:38px;height:38px;border-radius:12px;background:#0b5d55;color:#fff;font-weight:900;font-size:18px}
        .brand b{display:block;font-size:17px;color:#1c1917}
        .brand span{display:block;font-size:12px;color:#78716c}
        .btn{display:inline-block;padding:8px 16px;border-radius:12px;background:#0b5d55;color:#fff;font-size:14px;font-weight:600}
        .hero{padding:36px 0 8px}
        .hero h1{margin:0 0 6px;font-size:30px;color:#1c1917}
        .hero p{margin:0;color:#57534e;font-size:15px;max-width:620px}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;padding:22px 0 8px}
        .card{background:#fff;border:1px solid #e7e5e4;border-radius:18px;padding:20px;display:flex;flex-direction:column;gap:10px}
        .card-h{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap}
        .card-h h2{margin:0;font-size:20px;color:#1c1917}
        .card-h em{font-style:normal;font-size:13px;color:#78716c}
        .body{margin:0;font-size:14px;color:#44403c}
        .tech{display:flex;flex-wrap:wrap;gap:6px;margin:2px 0 0}
        .tech span{font-size:11px;color:#0b5d55;background:#eef6f4;border:1px solid #d6e9e4;border-radius:999px;padding:3px 9px}
        .meta{font-size:12px;color:#a8a29e}
        .badge{font-size:11px;color:#92400e;background:#fef3c7;border:1px solid #fde68a;border-radius:999px;padding:2px 9px;font-weight:600}
        .note{font-size:11px;color:#a16207;margin:0}
        .links{display:flex;gap:14px;flex-wrap:wrap;margin-top:auto;padding-top:8px;font-size:14px;font-weight:600}
        .links a{border-bottom:1px solid #b7dbd3;padding-bottom:1px}
        .foot{border-top:1px solid #e7e5e4;margin-top:26px;padding:18px 0 40px;font-size:12px;color:#78716c}
        @media (max-width:520px){.hero h1{font-size:24px}}
    </style>
</head>
<body>
<div class="top">
    <div class="wrap top-in">
        <div class="brand">
            <span class="logo">د</span>
            <span><b>دفتر</b><span>كل حاجة في مكان واحد</span></span>
        </div>
        <a class="btn" href="{{ url('/dashboard') }}">افتح التطبيق</a>
    </div>
</div>

<div class="wrap">
    <div class="hero">
        <h1>المشاريع</h1>
        <p>حاجات اتبنت من الصفر — كل واحد ليه مستودع على GitHub، بعضها متاح للعامة وبعضها خاص.</p>
    </div>

    <div class="grid">
        @foreach ($projects as $project)
            <div class="card">
                <div class="card-h">
                    <h2>{{ $project['name'] }}</h2>
                    @if (! empty($project['private']))
                        <span class="badge">مستودع خاص</span>
                    @endif
                    <em>{{ $project['tagline'] }}</em>
                </div>
                <p class="body">{{ $project['body'] }}</p>
                <div class="tech">
                    @foreach ($project['tech'] as $tech)
                        <span>{{ $tech }}</span>
                    @endforeach
                </div>
                <p class="meta" style="margin:0">{{ $project['meta'] }}</p>
                <div class="links">
                    <a href="{{ $project['repo'] }}" target="_blank" rel="noopener">GitHub ↗</a>
                    @if ($project['live'])
                        <a href="{{ $project['live'] }}" target="_blank" rel="noopener">نسخة شغالة ↗</a>
                    @endif
                </div>
                @if (! empty($project['private']))
                    <p class="note">الكود مش متاح للعامة — اللينك بيفتح لصاحب الحساب بس.</p>
                @endif
            </div>
        @endforeach
    </div>

    <div class="foot">
        GitHub: <a href="https://github.com/mahmoodmohamad" target="_blank" rel="noopener">github.com/mahmoodmohamad</a>
    </div>
</div>
</body>
</html>
