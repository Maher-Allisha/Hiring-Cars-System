<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('billing_managements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');

            $table->integer('invoice_number'); // رقم الفاتورة
            $table->date('invoice_date'); // تاريخ الفاتورة

            $table->integer('amount_before_tax'); // المبلغ قبل الضريبة
            $table->integer('tax_percentage'); // نسبة الضريبة من النظام تأتي من الاعدادات
            $table->integer('total_after_tax'); // المجموع بعد الضربية عملية حسابية و ليس ادخال يدوي

            $table->string('supplier_tax_number'); // نفسه ال tax_number
            $table->string('purchase_quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_managements');
    }
};
