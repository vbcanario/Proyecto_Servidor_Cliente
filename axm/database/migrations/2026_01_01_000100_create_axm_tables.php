<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rol del usuario: cliente, empleado, administrador, socio
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('cliente')->after('password');
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category', 30);          // urbanas, deportivas, edicion-limitada
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);
            $table->decimal('cost', 8, 2);            // coste de compra (para beneficio)
            $table->string('accent', 7)->default('#e10600'); // color del dibujo
            $table->boolean('featured')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('size');      // talla EU
            $table->string('color', 30);
            $table->unsignedInteger('stock')->default(0);
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedTinyInteger('percent');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('address');
            $table->string('city');
            $table->string('zip', 10);
            $table->string('delivery', 20)->default('estandar'); // estandar, express
            $table->string('payment', 20)->default('tarjeta');
            $table->string('status', 20)->default('procesando'); // procesando, en_camino, entregado, devuelto
            $table->string('coupon_code')->nullable();
            $table->decimal('subtotal', 9, 2);
            $table->decimal('discount', 9, 2)->default(0);
            $table->decimal('shipping', 9, 2)->default(0);
            $table->decimal('total', 9, 2);
            $table->timestamps();
        });

        Schema::create('order_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->unsignedTinyInteger('size');
            $table->string('color', 30);
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 8, 2);
            $table->decimal('unit_cost', 8, 2);
            $table->timestamps();
        });

        Schema::create('resale_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('brand');
            $table->string('model');
            $table->unsignedTinyInteger('size');
            $table->unsignedTinyInteger('condition');   // 1..10
            $table->boolean('has_box')->default(false);
            $table->boolean('has_accessories')->default(false);
            $table->boolean('authenticity_proof')->default(false);
            $table->string('demand', 10)->default('media'); // baja, media, alta
            $table->unsignedInteger('retail_price');
            $table->unsignedInteger('estimate_min');
            $table->unsignedInteger('estimate_max');
            $table->string('status', 20)->default('pendiente'); // pendiente, aprobada, rechazada
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('detail')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('resale_requests');
        Schema::dropIfExists('order_lines');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('brands');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
