# Training Center Management System (Laravel)

## طريقة التشغيل
1. أنشئ مشروع Laravel جديد:
   composer create-project laravel/laravel training-center
   cd training-center
2. انسخ محتويات هذا المجلد فوق المشروع (app, database, resources, routes) واقبل الاستبدال.
3. في ملف .env ضبط MySQL:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=training_center
   DB_USERNAME=root
   DB_PASSWORD=
   (وأنشئ قاعدة البيانات training_center)
4. في app/Providers/AppServiceProvider.php داخل boot() أضف (عشان شكل الـ pagination):
   \Illuminate\Pagination\Paginator::useBootstrapFive();
5. php artisan migrate --seed
6. php artisan serve  ثم افتح http://127.0.0.1:8000
