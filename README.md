# terminal 
php artisan make:model Book -mfsc --resource
php artisan migrate:fresh --seed

# migration

(
    $table->string('cot_chu_binh_thuong');
    $table->string('email')->unique();
    $table->text('doan_van_dai');
    $table->decimal('tien', 10, 2); // Tiền nong
    $table->date('ngay_thang');
    $table->boolean('trang_thai')->default(1);
    // Khóa ngoại (quan trọng)
    $table->foreignId('ten_bang_id')->constrained('ten_bangs')->onDelete('cascade');

)

# controller
 trong file controller
# model

# factory
public function definition(): array
{
    return [
        // --- 1. KHÓA NGOẠI (Foreign Key) ---
        // Mẹo: Luôn đặt lên đầu. Thay 'TenModelCha' bằng model bảng kia.
        'ten_cot_id' => \App\Models\TenModelCha::factory(),

        // --- 2. CÁC KIỂU CHỮ (String/Varchar) ---
        'name'          => $this->faker->name,                 // Tên người (Fullname)
        'email'         => $this->faker->unique()->safeEmail,  // Email (duy nhất)
        'phone'         => $this->faker->phoneNumber,          // Số điện thoại
        'address'       => $this->faker->address,              // Địa chỉ
        'title'         => $this->faker->sentence(4),          // Tiêu đề sách/bài viết (khoảng 4 từ)
        'code'          => $this->faker->unique()->bothify('CODE-####'), // Mã (Ví dụ: CODE-1928)
        'paragraph'     => $this->faker->paragraph,            // Đoạn văn dài (Description)

        // --- 3. CÁC KIỂU SỐ (Integer/Decimal) ---
        'so_luong'      => $this->faker->numberBetween(1, 100), // Số nguyên (Integer)
        'gia_tien'      => $this->faker->randomFloat(2, 10, 500), // Số thực (Decimal/Float), 2 số lẻ

        // --- 4. CÁC KIỂU NGÀY THÁNG (Date/DateTime) ---
        'ngay_sinh'     => $this->faker->date(),               // Ngày (Y-m-d)
        'ngay_gio'      => $this->faker->dateTime(),           // Ngày giờ (Y-m-d H:i:s)

        // --- 5. CÁC KIỂU LỰA CHỌN (Enum/Dropdown) ---
        // Dùng cho: Trạng thái, Loại phòng, Loại sách...
        'status'        => $this->faker->randomElement(['Active', 'Inactive', 'Pending']),
        'type'          => $this->faker->randomElement(['Loai A', 'Loai B', 'Loai C']),

        // --- 6. KIỂU ĐÚNG SAI (Boolean) ---
        'is_active'     => $this->faker->boolean,              // true/false
    ];
}

# database
trong file database

# route 
//Quan Sua cai nay quan trong
use App\Http\Controllers\EmployeeController;
// Trang chủ trỏ về danh sách phòng
Route::get('/', [EmployeeController::class, 'index']);

// Các route cho Resource Room
Route::resource('employees', EmployeeController::class);