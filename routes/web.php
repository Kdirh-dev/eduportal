<?php
// routes/web.php - VERSION FINALE
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\{
    HomeController,
    AuthController,
    ParentController,
    StudentController,
    EnrollmentController,
    AdminController
};

// Pages publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');

// Authentification
Route::get('/register/parent', [AuthController::class, 'showParentRegister'])->name('register.parent');
Route::post('/register/parent', [AuthController::class, 'registerParent']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées pour parents
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ParentController::class, 'dashboard'])->name('dashboard');

    // Profil parent
    Route::get('/parent/profile', [ParentController::class, 'profile'])->name('parent.profile');
    Route::put('/parent/profile', [ParentController::class, 'updateProfile'])->name('parent.profile.update');

    // Gestion des élèves
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');

    // Inscriptions
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/create/{student}', [EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::get('/enrollments/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
});

// Routes administrateur
Route::prefix('admin')->middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/enrollments', [AdminController::class, 'enrollments'])->name('admin.enrollments');
    Route::get('/enrollments/{enrollment}', [AdminController::class, 'enrollmentDetails'])->name('admin.enrollments.show');
    Route::put('/enrollments/{enrollment}/status', [AdminController::class, 'updateStatus'])->name('admin.enrollments.status');
   });
