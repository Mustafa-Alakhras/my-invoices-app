<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number');
            $table->date('invoice_date');
            $table->date('due_date');//تاريخ الاستقاق
            $table->string('product');
            $table->foreignId('section_id')->references('id')->on('sections')->cascadeOnDelete();
            $table->decimal('amount_collection', 8, 2)->nullable();//مبلغ التحصيل
            $table->decimal('amount_commission', 8, 2);//مبلغ العمولة
            $table->decimal('discount', 8, 2);
            $table->decimal('value_vat', 8, 2);//قيمة الضريبة
            $table->string('rate_vat');//نسبة الضريبة
            $table->decimal('total', 8, 2);//ثمانية أرقام مع رقمين بعد الفاصلة
            $table->string('status', 50);//مدفوعة أو غير مدفوعة ...
            $table->integer('value_status');//مدفوعة 1 غيرمدفوعة 2 ...
            $table->text('note')->nullable();//
            $table->date('payment_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
