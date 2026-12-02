<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('work_experiences', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->string('organization');
            $table->string('location')->nullable();
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.work_experiences ENABLE ROW LEVEL SECURITY');
            DB::statement('REVOKE ALL ON TABLE public.work_experiences FROM anon, authenticated');
            DB::statement('GRANT SELECT ON TABLE public.work_experiences TO anon, authenticated');
            DB::statement('CREATE POLICY work_experiences_public_read ON public.work_experiences FOR SELECT TO anon, authenticated USING (is_visible = true)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_experiences');
    }
};
