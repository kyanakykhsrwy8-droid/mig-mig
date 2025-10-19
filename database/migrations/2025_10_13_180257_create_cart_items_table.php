// database/migrations/xxxx_xx_xx_create_cart_items_table.php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartItemsTable extends Migration
{
public function up()
{
Schema::create('cart_items', function (Blueprint $table) {
$table->id();
$table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // شناسه کاربر (در صورت نیاز)
$table->foreignId('course_id')->constrained()->onDelete('cascade'); // شناسه دوره
$table->integer('quantity')->default(1); // تعداد
$table->decimal('price', 10, 2); // قیمت دوره
$table->timestamps();
});
}

public function down()
{
Schema::dropIfExists('cart_items');
}
}
