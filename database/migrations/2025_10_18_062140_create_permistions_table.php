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
        Schema::create('permistions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('المشتريات')->default(false);
            $table->boolean('العملاء')->default(false);
            $table->boolean('الموردين')->default(false);
            $table->boolean('انشاء فاتوره مبيعات')->default(false);
            $table->boolean('الاشعارات')->default(false);
            $table->boolean('ملاحظات زيل الفاتوره')->default(false);
            $table->boolean('قارئ الاسعار')->default(false);
            $table->boolean('اصدار التطبيق')->default(false);
            $table->boolean('ايقونات سوشيال ميديا')->default(false);
            $table->boolean('البيانات و النسخ الاحتبياطي')->default(false);
            $table->boolean('نسخ الاحتبياطي في جهازك')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permistions');
    }
};
