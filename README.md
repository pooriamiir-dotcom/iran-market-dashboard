# داشبورد بازار طلا و ارز

نسخهٔ وب داشبورد فارسی بازار، آمادهٔ انتشار روی Cloudflare Pages.

## انتشار روی Cloudflare Pages
- Framework preset: None
- Production branch: `main`
- Build command: خالی (بدون مرحلهٔ build)
- Build output directory: `.` (ریشهٔ مخزن، محل قرارگیری `index.html`)
- Root directory: پیش‌فرض مخزن

با اتصال GitHub به Cloudflare Pages، هر commit روی شاخهٔ `main` به‌صورت خودکار منتشر می‌شود.

## API
داشبورد داده‌ها را از Worker زیر دریافت می‌کند:

`https://iran-market-api.pooria-miir.workers.dev`

Endpoint قیمت‌ها: `/api/prices`

Endpoint تاریخچه: `/api/history?asset=usd&days=30`

## نکته
این مخزن فقط رابط کاربری است. Worker و پایگاه دادهٔ D1 جداگانه روی Cloudflare باقی می‌مانند.
