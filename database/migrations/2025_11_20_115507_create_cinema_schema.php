<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Фильмы
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedSmallInteger('duration_minutes');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Залы (showrooms) — в одном кинотеатре может быть несколько
        Schema::create('screens', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Hall 1", "IMAX"
            $table->timestamps();
        });

        // Типы мест: Standard, VIP, Couple и т.д.
        Schema::create('seat_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "VIP", "Couple"
            $table->decimal('price_multiplier', 3, 2)->default(1.00); // 1.50 = +50%
            $table->timestamps();
        });

        // Конкретные места в залах (привязаны к залу и типу)
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screen_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seat_type_id')->constrained()->cascadeOnDelete();
            $table->string('row'); // 'A', 'B', 'C'...
            $table->unsignedTinyInteger('number'); // 1, 2, ..., 20
            $table->boolean('is_active')->default(true); // на случай ремонта/блокировки
            $table->timestamps();

            $table->unique(['screen_id', 'row', 'number']);
        });

        // Сеансы (показы): фильм + зал + время + базовая цена
        Schema::create('shows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('screen_id')->constrained()->cascadeOnDelete();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->decimal('base_price', 8, 2); // базовая цена за этот сеанс
            $table->timestamps();
        });

        // Бронирования: кто, какой сеанс, какое место
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('show_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seat_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->timestamps();

            // Одно место на один сеанс можно забронировать только один раз
            $table->unique(['show_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('shows');
        Schema::dropIfExists('seats');
        Schema::dropIfExists('seat_types');
        Schema::dropIfExists('screens');
        Schema::dropIfExists('movies');
    }
};
