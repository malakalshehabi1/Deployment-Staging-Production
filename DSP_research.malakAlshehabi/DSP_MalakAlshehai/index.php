<?php require __DIR__ . '/security.php'; ?>
<!doctype html>
<html lang="ar" dir="rtl" data-env="">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Deployment · Staging · Production</title>
  <meta name="description" content="شرح تفاعلي للنشر وبيئتي التجهيز والإنتاج، مع تجربة عملية مسجّلة من التنفيذ الفعلي.">
  <meta name="theme-color" content="#0B0E12">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;700&family=JetBrains+Mono:wght@400;600&display=swap">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <div id="bar"></div>
  <header class="top" id="hd">
    <div class="wrap">
      <a class="brand" href="#top" aria-label="الصفحة الرئيسية"><i>Dev</i> › <u>Stg</u> › <s>Prod</s></a>
      <nav class="links" id="nav" aria-label="أقسام الصفحة">
        <a href="#s1">التعريف</a><a href="#s2">الهدف</a><a href="#s3">الوظيفة</a><a href="#s4">أين يُستخدم</a><a
          href="#s5">الفائدة</a><a href="#s6">الطريقة</a><a href="#s7">البدائل</a><a href="#s8">مجاني أم مدفوع</a><a
          href="#s9">Demo</a><a href="#s10">الرأي</a>
      </nav>
      <div class="lens" role="group" aria-label="عدسة البيئة"><button class="pill" data-e="dev" aria-pressed="false"
          title="Development">DEV</button><button class="pill" data-e="stg" aria-pressed="false"
          title="Staging">STG</button><button class="pill" data-e="prd" aria-pressed="false"
          title="Production">PROD</button></div>
      <button class="menu" id="menu" aria-label="القائمة" aria-expanded="false">☰</button>
    </div>
  </header>
  <main id="top">
    <div class="hero">
      <div class="wrap">
        <div class="kick">ويب 3 </div>
        <h1 class="big"><span class="d">Deployment</span><span class="s">Staging</span><span class="p">Production</span>
        </h1>
        <p class="sub-ar">النشر، وبيئة التجهيز، وبيئة الإنتاج</p>

        <div class="lead reveal">
          <p>كثيراً ما تُذكر هذه الكلمات معاً، فيظن القارئ أنها ثلاثة أنواع من العمليات. والصحيح أن <b>Deployment</b>
            (النشر) عملية، أما <b>Staging</b> (بيئة التجهيز) و<b>Production</b> (بيئة الإنتاج) فمكانان يُنشر إليهما
            التطبيق. لذلك نقول: نعمل Deployment إلى Staging، ثم نعمل Deployment إلى Production. ويسبقهما مكان ثالث هو
            <b>Development</b> (بيئة التطوير)، أي جهاز المبرمج نفسه
          </p>
        </div>
        <div class="pipe reveal">

          <div class="track">
            <button class="node" data-e="dev" aria-pressed="false"><b>Development</b><small>التطوير · جهاز
                المبرمج</small></button>
            <div class="link"><i></i></div>
            <button class="node" data-e="stg" aria-pressed="false"><b>Staging</b><small>التجهيز · قبل
                الإنتاج</small></button>
            <div class="link l2"><i></i></div>
            <button class="node" data-e="prd" aria-pressed="false"><b>Production</b><small>الإنتاج ·
                المستخدمون</small></button>
          </div>
          <div class="dim" id="dim" aria-live="polite">
            <p class="ph">اضغط على بيئة لتظهر تفاصيلها</p>
          </div>
        </div>
      </div>
    </div>

    <div class="wrap">

      <!-- ========== القسم 1 ========== -->
      <section class="sec reveal" id="s1">
        <div class="head"><span class="num">01</span>
          <h2>التعريف وأصل التسمية</h2>
        </div>
        <p><b>Deployment (النشر):</b> هو أن تأخذ نسخة جاهزة من التطبيق وتضعها في مكان يعمل فيه فعلاً: تنقل الملفات،
          وتطبّق إعدادات ذلك المكان، وتشغّل التطبيق، ثم تتأكد أنه يستجيب. وهو عملية تتكرر مع كل تحديث، وليس مكاناً. أما
          الاسم فمأخوذ من الفعل الإنجليزي deploy بمعنى «ينشر ويوزّع»</p>
        <p><b>Staging (بيئة التجهيز أو ما قبل الإنتاج):</b> بيئة منفصلة عن بيئة المستخدمين، تُبنى لتشبهها قدر الإمكان،
          ننشر إليها النسخة الجديدة لنجرّبها قبل أن يراها أحد. تصفها Microsoft بأنها تطبيق حي له عنوان خاص، يُنشر إليه
          ثم يُتحقق منه قبل نقله إلى الإنتاج. وتذكر GitHub أن البيئات أهداف نشر مثل production وstaging وdevelopment.
          وكلمة stage تعني «مرحلة» أو «منصة»، فالاسم يشير إلى المرحلة التي تسبق الظهور أمام الجمهور</p>
        <p><b>Production (بيئة الإنتاج):</b> هي البيئة الحية التي يستخدمها الناس فعلاً وتحمل بياناتهم الحقيقية. تصفها
          Vercel بأنها النسخة الحية الموجّهة للمستخدمين، وتخدم النطاق الرسمي للموقع. والاسم يعني «الإنتاج»، أي المكان
          الذي يعمل فيه المنتج فعلاً</p>
        <p>والجدول التالي يلخّص الفروق بين البيئات الثلاث. الجدول تعميم شائع وليس قاعدة ملزمة، وكل فريق يضبط بيئاته
          بطريقته</p>

        <div class="cmp" id="cmp"></div>
      </section>



      <!-- ========== القسم 2 ========== -->
      <section class="sec reveal" id="s2">
        <div class="head"><span class="num">02</span>
          <h2>الهدف من وجودها</h2>
        </div>
        <p>المشكلة المعروفة هي «يعمل عندي ولا يعمل عندك». الكود الذي ينجح على جهاز المبرمج قد يفشل على الخادم لاختلاف
          نظام التشغيل أو الإصدارات أو الإعدادات أو حجم البيانات. تسمي منهجية Twelve-Factor هذا الاختلاف «فجوات» بين
          التطوير والإنتاج، وتحصرها في ثلاث: فجوة الوقت (يمر وقت طويل قبل وصول الكود إلى الإنتاج)، وفجوة الأشخاص (من
          يكتب الكود ليس من ينشره)، وفجوة الأدوات (كأن تستخدم قاعدة بيانات مختلفة محلياً وفي الإنتاج)</p>
        <p>وكل مصطلح من الثلاثة يعالج جزءاً من المشكلة. Deployment المنظّم يجعل النقل سريعاً ومتكرراً بدل أن يكون مغامرة
          يدوية. وStaging يعطينا مكاناً نكتشف فيه الأخطاء دون أن يتضرر أحد. وProduction موجود لأن البرنامج في النهاية لا
          بد أن يخدم الناس في مكان ما. ويشرح Martin Fowler الفكرة نفسها باسم «خط النشر» (Deployment Pipeline): يمر
          التغيير بمراحل متتابعة، كل مرحلة تعطي ثقة أكبر من التي قبلها، فتُكتشف أغلب المشاكل مبكراً</p>
        <p>وإذا نُشر التغيير مباشرة دون Staging، فالمستخدم هو من يكتشف الخطأ. في التجربة العملية (القسم 9) نجحت
          الاختبارات الآلية كلها، ومع ذلك كانت النسخة المنشورة معطوبة، ولم يُكتشف ذلك إلا عند فحص النسخة نفسها على
          Staging</p>
      </section>


      <!-- ========== القسم 3 ========== -->
      <section class="sec reveal" id="s3">
        <div class="head"><span class="num">03</span>
          <h2>الوظيفة وكيف تعمل</h2>
        </div>
        <p class="lead"><b>Deployment</b> ينفّذ عادةً هذه الخطوات:</p>
        <ol class="flow">
          <li>بناء الكود (Build) لإخراج الملفات النهائية</li>
          <li>نقل الناتج إلى البيئة المطلوبة</li>
          <li>تطبيق إعدادات تلك البيئة وأسرارها، مثل عنوان قاعدة البيانات</li>
          <li>تشغيل التطبيق والتأكد أنه يستجيب (فحص الصحة Health check)</li>
        </ol>
        <p>وإذا ربطناه بأداة مثل GitHub Actions صار آلياً، فتُربط المهمة ببيئة باسمها، ويظهر النشر في صفحة المستودع</p>
        <p><b>Staging</b> يستقبل النسخة المرشّحة للإصدار (Release Candidate). وفيه نفحص ما لا تكشفه الاختبارات المحلية.
          هل تعمل النسخة المنشورة فعلاً؟ وهل تتفاعل أجزاؤها مع بعضها بإعدادات قريبة من الحقيقية؟ ويفضّل أن تكون بياناته
          تجريبية لا بيانات المستخدمين. وتصف مقالة منشورة على موقع Amazon مرحلة gamma بأنها «شبيهة بالإنتاج قدر
          الإمكان»، بالإعدادات والمراقبة نفسها</p>
        <p><b>Production</b> يخدم الناس ويُراقب باستمرار، ولا يُنشر إليه إلا ما نجح في المراحل السابقة</p>
        <p>مثال مبسّط: متجر إلكتروني أضاف «كود خصم» في Staging يجرّب الفريق طلب شراء تجريبياً بالكود إذا حسب المبلغ
          صحيحاً يُنشر الكود نفسه إلى Production، وإن أخطأ ظهر الخطأ للفريق لا للزبائن</p>
      </section>


      <!-- ========== القسم 4 ========== -->
      <section class="sec reveal" id="s4">
        <div class="head"><span class="num">04</span>
          <h2>أين تُستخدم؟</h2>
        </div>
        <p class="lead">هناك فرق بين شركة تصف ممارستها الداخلية في مقالة منشورة، ومنصة تقدّم هذه المفاهيم كميزة في
          منتجها</p>
        <h3 class="sub"><b>ممارسات شركات موثّقة:</b></h3>
        <div class="grid2">
          <article class="card">
            <h4>Amazon</h4>
            <p>تصف Clare Liguori في مكتبة بناة أمازون (Amazon Builders&#x27; Library) أن خطوط النشر تمر بمراحل قبل
              الإنتاج، منها alpha وbeta للاختبارات الوظيفية، وgamma الشبيهة بالإنتاج، وفيها مرحلة one-box تُطبَّق فيها
              النسخة الجديدة على وحدة واحدة فقط </p>
          </article>
          <article class="card">
            <h4>GitHub</h4>
            <p>يذكر المهندس Aman Gupta في مدونة GitHub الهندسية أن للشركة بيئات staging (مثل lab وgarage) لا يصل إليها
              إلا موظفوها، وتحاكي أجزاء من الإنتاج لتجربة الفروع. المقالة منشورة عام 2015 (ومحدّثة 2024)، فقد تكون
              الممارسة تغيّرت منذ ذلك الوقت</p>
          </article>
        </div>
        <h3 class="sub"><b>منصات تقدّم المفاهيم كميزات:</b></h3>
        <div class="grid3">
          <article class="card">
            <h4>Microsoft Azure App Service</h4>
            <p>خانات النشر (Deployment slots)؛ تنشر إلى خانة غير إنتاجية ثم تبدّلها (Swap) مع الإنتاج بعد تسخينها
              وتتراجع بتبديل الخانتين مرة ثانية</p>
          </article>
          <article class="card">
            <h4>Heroku Pipelines</h4>
            <p>مراحل development وreview وstaging وproduction، وتُرقّى النسخة المبنية نفسها من مرحلة إلى التي بعدها</p>
          </article>
          <article class="card">
            <h4>Vercel وNetlify</h4>
            <p>بيئات معاينة (Preview) وفروع اختبار بروابط مستقلة قبل الإنتاج</p>
          </article>
        </div>
      </section>


      <!-- ========== القسم 5 ========== -->
      <section class="sec reveal" id="s5">
        <div class="head"><span class="num">05</span>
          <h2>الفائدة العملية</h2>
        </div>
        <div class="tabs" data-tabs>
          <div class="tablist" role="tablist"><button role="tab" aria-selected="true" data-pane="p50">للمبرمج</button>
            <button role="tab" aria-selected="false" data-pane="p51">للفريق</button>
            <button role="tab" aria-selected="false" data-pane="p52">للشركة</button>
            <button role="tab" aria-selected="false" data-pane="p53">وللمستخدم</button>
          </div>
          <div role="tabpanel" id="p50">
            <p>يجرّب تغييره في بيئة شبيهة بالحقيقية دون خوف من كسر الموقع، ويعرف بسرعة إن كان خطؤه من الكود أم من
              الإعدادات</p>
          </div>
          <div role="tabpanel" id="p51" hidden>
            <p>يراجع الجميع النسخة نفسها قبل إصدارها، وتقل الأخطاء البشرية لأن النشر آلي، ويسهل معرفة أي نسخة تعمل في أي
              بيئة: في التجربة العملية يظهر رقم الإصدار والـ commit على كل صفحة</p>
          </div>
          <div role="tabpanel" id="p52" hidden>
            <p>تقل الأعطال المكلفة، ويمكن اشتراط موافقة شخص مسؤول قبل أي نشر إلى الإنتاج. وتحمي الأسرار والبيانات بفصلها
              بين البيئات؛ فـ GitHub لا تعطي المهمة أسرار البيئة إلا بعد اجتياز قواعد الحماية. ويعرّف Martin Fowler
              التسليم المستمر (Continuous Delivery) بأنه بناء البرنامج بحيث يمكن إصداره إلى الإنتاج في أي وقت، اعتماداً
              على الاختبار الآلي وخط النشر</p>
          </div>
          <div role="tabpanel" id="p53" hidden>
            <p>تطبيق أكثر استقراراً وتحديثات بلا انقطاع، كما في تبديل الخانات في Azure</p>
          </div>
        </div>
        <aside class="callout">
          <p>لكن Staging لا يضمن اكتشاف كل شيء، فيبقى الفرق في حجم البيانات والحمل بينه وبين الإنتاج. ولهذا تضيف الشركات
            الكبيرة مراقبة وإطلاقاً تدريجياً، كمرحلة one-box عند Amazon</p>
        </aside>
      </section>


      <!-- ========== القسم 6 ========== -->
      <section class="sec reveal" id="s6">
        <div class="head"><span class="num">06</span>
          <h2>طريقة الاستخدام</h2>
        </div>
        <p class="lead">نتتبّع هنا تغييراً واحداً هو «إضافة كود خصم» عبر المراحل الثلاث</p>
        <div class="tabs stepper" data-tabs>
          <div class="tablist" role="tablist"><button role="tab" class="envtab" data-env="dev" aria-selected="true"
              data-pane="s6dev"><span>1</span>Development<small>التطوير</small></button>
            <button role="tab" class="envtab" data-env="stg" aria-selected="false"
              data-pane="s6stg"><span>2</span>Staging<small>التجهيز</small></button>
            <button role="tab" class="envtab" data-env="prd" aria-selected="false"
              data-pane="s6prd"><span>3</span>Production<small>الإنتاج</small></button>
          </div>
          <div role="tabpanel" id="s6dev" data-env="dev">
            <p>المبرمج يكتب الميزة على فرع خاص (feature branch) ويشغّلها على جهازه وتجري الاختبارات الآلية. ينتقل
              التغيير عندما تنجح الاختبارات ويراجع زميل الكود في طلب دمج (Pull Request). إذا فشل شيء أصلحه محلياً دون أن
              يتأثر أحد</p>
            <div class="cmd"><button class="copy" aria-label="نسخ الأوامر">نسخ</button>
              <pre dir="ltr">git checkout -b feature/discount-code      # 1) develop
git commit -am &quot;feat: discount codes&quot;</pre>
            </div>
          </div>
          <div role="tabpanel" id="s6stg" data-env="stg" hidden>
            <p>يُدمج الفرع في فرع <code dir="ltr">staging</code> فيُنشر تلقائياً إلى رابط الاختبار. يتولى الفريق أو فريق
              الجودة فحص الدخان (Smoke test)، وهو فحص سريع يتأكد أن النسخة المنشورة تعمل في أبسط صورها، ثم اختبارات
              التكامل والمراجعة اليدوية. لا ينتقل التغيير إلا إذا نجحت الفحوص ووافق المسؤول. وإذا ظهر خطأ مُنع الانتقال،
              وعاد المبرمج للإصلاح ثم أُعيد النشر إلى Staging</p>
            <div class="cmd"><button class="copy" aria-label="نسخ الأوامر">نسخ</button>
              <pre dir="ltr">git checkout staging &amp;&amp; git merge --no-ff feature/discount-code
git push origin staging                    # 2) deploy to staging
# ... test and review on the staging URL ...</pre>
            </div>
          </div>
          <div role="tabpanel" id="s6prd" data-env="prd" hidden>
            <p>يُدمج <code dir="ltr">staging</code> في <code dir="ltr">main</code> فيُنشر الـ commit نفسه الذي اختُبر.
              يتولى ذلك مسؤول الإصدار أو فريق DevOps، ثم يُفحص التطبيق بعد النشر ويُراقب. وإذا ظهر خطأ يُرجَع إلى
              الإصدار السابق (Rollback) ثم يُحلَّل السبب. ويمكن في GitHub جعل بيئة production تنتظر موافقة مراجعين قبل
              أن تبدأ المهمة. وهذه القاعدة (Required reviewers) متاحة على خطط GitHub Free وPro وTeam للمستودعات العامة
              فقط، بحسب توثيق GitHub</p>
            <div class="cmd"><button class="copy" aria-label="نسخ الأوامر">نسخ</button>
              <pre dir="ltr">git checkout main &amp;&amp; git merge --ff-only staging
git push origin main                       # 3) deploy to production</pre>
            </div>
            <p class="mini">وهذا مقطع من ملف GitHub Actions يربط المهمة ببيئة production، بالصياغة الموثقة في GitHub
              Docs:</p>
            <div class="cmd"><button class="copy" aria-label="نسخ الأوامر">نسخ</button>
              <pre dir="ltr">on:
  push:
    branches: [main]
jobs:
  deploy-production:
    runs-on: ubuntu-latest
    environment:
      name: production</pre>
            </div>
          </div>
        </div>

        <p class="note-end">تفصيل مهم: بعض المنصات تنقل الناتج المبني نفسه من staging إلى production دون إعادة بناء، مثل
          Heroku</p>
      </section>


      <!-- ========== القسم 7 ========== -->
      <section class="sec reveal" id="s7">
        <div class="head"><span class="num">07</span>
          <h2>البدائل والمفاهيم القريبة</h2>
        </div>
        <p class="lead">ليست هذه كلها بدائل مباشرة؛ بعضها بيئات أخرى في السلسلة وبعضها ممارسات أو أدوات. وهذه علاقة كل
          منها بالمفاهيم الثلاثة:</p>
        <div class="acc">
          <details>
            <summary>Preview / Branch deploy (النشر المؤقت)</summary>
            <p>رابط تجريبي لكل فرع أو Pull Request. هو أخف من Staging الدائم، ويكفي المشاريع الصغيرة</p>
          </details>
          <details>
            <summary>Testing / QA / Pre-production</summary>
            <p>بيئات أخرى بحسب الشركة. بيئة QA يستخدمها فريق الجودة وقد تسبق Staging أو تقوم مقامه، وPre-production اسم
              آخر شائع لبيئة Staging؛ فـ Vercel تصف بيئة Preview بأنها «ما قبل الإنتاج»</p>
          </details>
          <details>
            <summary>Continuous Delivery وContinuous Deployment</summary>
            <p>ممارسات وليست بيئات. الأول أن يبقى البرنامج جاهزاً للإصدار في أي وقت، والثاني أن يُنشر كل تغيير ناجح إلى
              الإنتاج آلياً، ويحتاج الثاني إلى الأول</p>
          </details>
          <details>
            <summary>Docker</summary>
            <p>لا يغني عن Staging. هو يجعل التطبيق يعمل بالطريقة نفسها في التطوير والاختبار والإنتاج، فيقلل الاختلاف بين
              البيئات</p>
          </details>
          <details>
            <summary>أدوات CI/CD مثل GitHub Actions</summary>
            <p>هي التي تنفّذ Deployment وتوصل البيئات ببعضها</p>
          </details>
        </div>
      </section>


      <!-- ========== القسم 8 ========== -->
      <section class="sec reveal" id="s8">
        <div class="head"><span class="num">08</span>
          <h2>مجاني أم مدفوع؟</h2>
        </div>
        <p class="lead"> الأسعار من صفحات الشركات الرسمية بين 3 و14 ديسمبر 2026. الأسعار بالدولار الأمريكي كما
          نُشرت، لكنها تتغير</p>
        <div class="chips" role="group" aria-label="اختر المنصة"><button class="chip on" data-p="all">الكل</button>
          <button class="chip" data-p="0">GitHub Actions</button>
          <button class="chip" data-p="1">GitHub Environments</button>
          <button class="chip" data-p="2">Vercel</button>
          <button class="chip" data-p="3">Netlify</button>
          <button class="chip" data-p="4">AWS</button>
          <button class="chip" data-p="5">Azure App Service</button>
        </div>
        <div class="viewtog" role="group"><button class="on" data-v="both">مجاني + مدفوع</button>
          <button data-v="free">المجاني فقط</button>
          <button data-v="paid">المدفوع فقط</button>
        </div>
        <div class="prices" data-view="both">
          <article class="price" data-p="0">
            <h4>GitHub Actions</h4>
            <div class="two">
              <div class="free"><span class="tag">مجاني</span>
                <p>خطة Free: رصيد حوسبة 12 دولار شهرياً و500MB تخزين للمخرجات. المستودعات العامة مجانية على المشغّلات
                  القياسية</p>
              </div>
              <div class="paid"><span class="tag">مدفوع</span>
                <p>الخطط المدفوعة تعطي رصيداً شهرياً أكبر (وليست هذه أسعار اشتراك): Pro 18 دولار و1GB، وTeam 18 دولار
                  و2GB، وEnterprise Cloud 300 دولار و50GB. بعد انتهاء الرصيد: 0.006 دولار للدقيقة على Linux بنواتين</p>
              </div>
            </div>
          </article>
          <article class="price" data-p="1">
            <h4>GitHub Environments</h4>
            <div class="two">
              <div class="free"><span class="tag">مجاني</span>
                <p>للمستودعات العامة على كل الخطط الحالية</p>
              </div>
              <div class="paid"><span class="tag">مدفوع</span>
                <p>للمستودعات الخاصة يلزم Pro أو Team أو Enterprise. وقواعد Required reviewers وWait timer على Free وPro
                  وTeam للمستودعات العامة فقط</p>
              </div>
            </div>
          </article>
          <article class="price" data-p="2">
            <h4>Vercel</h4>
            <div class="two">
              <div class="free"><span class="tag">مجاني</span>
                <p>Hobby: 0 دولار، ولا يمكن شراء استخدام إضافي. يمكن عمل staging عبر فرع معاينة على كل الخطط</p>
              </div>
              <div class="paid"><span class="tag">مدفوع</span>
                <p>Pro: 20 دولار شهرياً مع رصيد استخدام 20 دولار. بيئة مخصصة واحدة لكل مشروع، وكل 5 بيئات إضافية 50
                  دولار شهرياً. Enterprise: سعر مخصص (12 بيئة مشمولة، حتى 22). دون ضرائب</p>
              </div>
            </div>
          </article>
          <article class="price" data-p="3">
            <h4>Netlify</h4>
            <div class="two">
              <div class="free"><span class="tag">مجاني</span>
                <p>Free: 0 دولار و300 credit شهرياً بحد صارم. المعاينات وفروع الاختبار متاحة على كل الخطط</p>
              </div>
              <div class="paid"><span class="tag">مدفوع</span>
                <p>Personal: 9 دولار شهرياً و1,000 credit. Pro: 20 دولار شهرياً و3,000 إلى 20,000 credit. Enterprise:
                  مخصص. العملة غير مسمّاة في الصفحة</p>
              </div>
            </div>
          </article>
          <article class="price" data-p="4">
            <h4>AWS</h4>
            <div class="two">
              <div class="free"><span class="tag">مجاني</span>
                <p>خطة Free: رصيد حتى 200 دولار (100 دولار عند التسجيل وحتى 100 دولار بتجربة الخدمات). يُغلق الحساب بعد
                  6 أشهر أو عند نفاد الرصيد</p>
              </div>
              <div class="paid"><span class="tag">مدفوع</span>
                <p>خطة Paid: دفع حسب الاستخدام، ورصيد حتى 200 دولار للمشتركين الجدد</p>
              </div>
            </div>
          </article>
          <article class="price" data-p="5">
            <h4>Azure App Service</h4>
            <div class="two">
              <div class="free"><span class="tag">مجاني</span>
                <p>الخانات (slots) نفسها بلا تكلفة إضافية</p>
              </div>
              <div class="paid"><span class="tag">مدفوع</span>
                <p>تحتاج مستوى Standard أو Premium أو Isolated؛ ويدعم Standard خمس خانات</p>
              </div>
            </div>
          </article>
        </div>
        <aside class="callout">
          <p>الخلاصة العملية: يمكن لطالب أن ينفّذ المسار كاملاً مجاناً (مستودع GitHub عام مع GitHub Actions، وموقع على
            Netlify أو Vercel بالخطة المجانية). أما البيئات المخصصة الدائمة في Vercel، أو قواعد الموافقة على مستودع خاص
            في GitHub، فتحتاج خططاً مدفوعة</p>
        </aside>
      </section>



      <!-- ========== القسم 9 ========== -->
      <section class="sec" id="s9">
        <div class="head"><span class="num">09</span>
          <h2>مثال عملي (Demo)</h2>
        </div>
        <p>التطبيق حاسبة صغيرة تضيف ضريبة 15% (نسبة توضيحية) إلى السعر، ثم أُضيف إليها كود خصم. شُغّلت البيئات الثلاث
          على الجهاز نفسه بثلاثة منافذ: التطوير 3000، وStaging 4000، وProduction 5000. ويظهر شريط ملوّن أعلى كل صفحة
          يبيّن البيئة والإصدار</p>

        <div class="sim" id="sim">
          <div class="hd">
            <div></div><button class="btn" id="reset">إعادة من البداية</button>
          </div>
          <div class="ctl"><span>النسخة:</span>
            <div class="seg" role="radiogroup" aria-label="اختر النسخة"><label><input type="radio" name="v" value="v110"
                  checked><span>v1.1.0 · 394b012</span></label><label><input type="radio" name="v"
                  value="v111"><span>v1.1.1 · 27d9568</span></label></div>
            <button class="btn stg" id="bDeploy">1 · انشر إلى Staging</button>
            <button class="btn prd" id="bPromote" disabled>2 · رقِّ إلى Production</button>
          </div>
          <div class="envs">
            <div>
              <div class="site" data-e="stg" id="stgSite"></div>
            </div>
            <div>
              <div class="site" data-e="prd" id="prdSite"></div>
            </div>
          </div>
          <pre class="term" id="term" aria-live="polite"
            tabindex="0"><span class="m">$ جاهز. Production يعمل الآن بالإصدار 1.0.0. اختر نسخة ثم انشرها إلى Staging.</span></pre>
          <div class="verdict" id="verdict" role="status"></div>
        </div>
        <section class="dstep" data-env="dev">
          <h3><span class="dot"></span>الخطوة 1: إصدار أول على المسارين</h3>
          <p>نُشر الإصدار 1.0.0 أولاً إلى Staging، ونجح فحص الدخان، ثم نُشر الـ commit نفسه إلى Production. هذا هو
            المسار الطبيعي عندما لا توجد مشكلة</p>
        </section>
        <section class="dstep" data-env="dev">
          <h3><span class="dot"></span>الخطوة 2: ميزة جديدة تعمل في التطوير</h3>
          <p>أُضيف كود خصم (الإصدار 1.1.0). نجحت الاختبارات الآلية الخمسة، وعملت الميزة على جهاز التطوير: إدخال SAVE10
            على سعر 100000 أعطى 103500 ل.س (خصم 10% ثم ضريبة 15%)</p>
          <figure class="shot "><button class="zoom" data-src="img/1-development.webp" aria-label="تكبير الصورة"><img
                src="img/1-development.webp" width="1440" height="1120" loading="lazy"
                alt="التطبيق على بيئة التطوير"></button>
          </figure>
        </section>
        <section class="dstep" data-env="stg">
          <h3><span class="dot"></span>الخطوة 3: Staging يكشف الخطأ</h3>
          <p>دُمج الفرع في <code dir="ltr">staging</code> ونُشر. فشل فحص الدخان: الملف <code
              dir="ltr">discount.js</code> غير موجود على الخادم (HTTP 404)، لأن سكربت البناء كان ينسخ قائمة ملفات ثابتة
            نسي أن يضيف إليها الملف الجديد. اختبارات الوحدة لم تلتقط هذا لأنها تقرأ الكود من مجلد المصدر لا من النسخة
            المنشورة. وقد رفض سكربت الترقية نقل النسخة إلى Production</p>
          <figure class="shot "><button class="zoom" data-src="img/2-staging-smoke-test-fails-terminal.webp"
              aria-label="تكبير الصورة"><img src="img/2-staging-smoke-test-fails-terminal.webp" width="1500" height="771" loading="lazy"
                alt="ناتج أوامر Staging وفشل فحص الدخان"></button>
          </figure>
          <figure class="shot "><button class="zoom" data-src="img/3-staging-broken-page.webp"
              aria-label="تكبير الصورة"><img src="img/3-staging-broken-page.webp" width="1440" height="1120"
                loading="lazy"
                alt="صفحة Staging المعطوبة"></button>
          </figure>
        </section>
        <section class="dstep" data-env="prd">
          <h3><span class="dot"></span>الخطوة 4: Production لم يتأثر</h3>
          <p>بقي الموقع الحقيقي على الإصدار 1.0.0 طوال الوقت. هذه هي فائدة Staging العملية: وقع الخطأ في مكان لا يراه
            المستخدمون</p>
          <figure class="shot "><button class="zoom" data-src="img/4-production-untouched.webp"
              aria-label="تكبير الصورة"><img src="img/4-production-untouched.webp" width="1440" height="1120"
                loading="lazy"
                alt="Production ما زال سليماً"></button>
          </figure>
        </section>
        <section class="dstep" data-env="dev">
          <h3><span class="dot"></span>الخطوة 5: الإصلاح ثم الترقية</h3>
          <p>عُدّل سكربت البناء ليكتفي بنسخ مجلد <code dir="ltr">src</code> كاملاً، وأُضيف اختبار يتحقق أن كل ملف مستورد
            موجود في ناتج البناء، فصارت الاختبارات ستة ناجحة (الإصدار 1.1.1). نُشرت النسخة إلى Staging فنجح الفحص كله،
            ثم نُشر الـ commit نفسه إلى Production بعد نجاح الفحص الآلي. لم يتدخل شخص بالموافقة في هذه التجربة؛ في العمل
            الحقيقي يوضع هنا توقف للموافقة</p>
          <figure class="shot "><button class="zoom" data-src="img/5-fixed-and-promoted-terminal.webp"
              aria-label="تكبير الصورة"><img src="img/5-fixed-and-promoted-terminal.webp" width="1500" height="1144"
                loading="lazy"
                alt="نجاح الفحص على Staging ثم الترقية إلى Production"></button>
          </figure>
        </section>
        <section class="dstep" data-env="dev">
          <h3><span class="dot"></span>الخطوة 6: الرابط التجريبي والرابط الإنتاجي</h3>
          <p>البيئتان تعملان الآن بالإصدار نفسه، وتختلفان في العنوان وفي لون الشريط. في الاستضافة الحقيقية يكون الفرق في
            العنوان: ينشئ أمر Netlify نسخة تجريبية (Draft) برابط يبدأ بالاسم المستعار الذي تحدده، بينما يقود الخيار
            <code dir="ltr">--prod</code> إلى الموقع الحي. وتصف Netlify نسخ الفروع بروابط تبدأ باسم الفرع
          </p>
          <figure class="shot "><button class="zoom" data-src="img/6-staging-vs-production.webp"
              aria-label="تكبير الصورة"><img src="img/6-staging-vs-production.webp" width="1500" height="625"
                loading="lazy"
                alt="Staging وProduction جنباً إلى جنب"></button>
          </figure>
        </section>

        

      </section>



      <!-- ========== القسم 10 ========== -->
      <section class="sec reveal" id="s10">
        <div class="head"><span class="num">10</span>
          <h2>الرأي الشخصي</h2>
        </div>
        <p><b>متى يكون Staging ضرورياً؟</b> برأيي يصبح ضرورياً عندما يكون هناك مستخدمون حقيقيون وبيانات حساسة، أو عندما
          يكون الخطأ مكلفاً كالدفع والحجز، أو عندما يعمل على المشروع أكثر من شخص، أو عندما يعتمد التطبيق على قاعدة
          بيانات وخدمات خارجية يصعب تقليدها على الجهاز. وقد رأينا في التجربة خطأً لا تكشفه اختبارات الوحدة ظهر فقط في
          النسخة المنشورة</p>
        <p><b>متى يمكن الاستغناء عنه؟</b> في مشروع صغير لا يعتمد عليه أحد</p>
        <p><b>متى نحتاج Production؟</b> من اللحظة التي يعتمد فيها أحد على الخدمة؛ فهي البيئة الوحيدة التي تحمل بيانات
          وحركة حقيقية، ولذلك تحتاج مراقبة وحماية أكبر</p>
        <p><b>أبرز السلبيات والتحديات:</b> كلفة إضافية (البيئات المخصصة في Vercel مثلاً تُدفع بحزم)، وصعوبة جعل Staging
          مطابقاً للإنتاج في البيانات والحمل، وخطر تسرب بيانات حقيقية إليه، وبطء الإصدار إذا بقيت المراجعة يدوية، وتعقيد
          إدارة أسرار كل بيئة</p>
        <p><b>هل تستحق التكلفة؟</b> للفرق والمنتجات الحقيقية أرى أنها تستحق، لأن كلفة بيئة إضافية أقل من كلفة عطل في
          الإنتاج. وللمشاريع الصغيرة الخيارات المجانية (الجدول في القسم 8) تجعل الكلفة قريبة من الصفر، فلا مبرر لتجاهل
          الفكرة حتى لو كان Staging مجرد رابط معاينة مؤقت</p>
      </section>

    </div>
  </main>
  <footer>
    <div class="wrap">جامعة باشاك شهير<br>ملاك الشهابي – 2026</div>
  </footer>
  <dialog id="lb"><img alt=""></dialog>
  <script src="js/core.js"></script>
  <script src="js/ui.js"></script>
  <script src="js/demo.js"></script>
  <script src="js/main.js"></script>
</body>

</html>
