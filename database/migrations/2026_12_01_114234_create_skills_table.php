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
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('Tools');
            $table->string('proficiency')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.skills ENABLE ROW LEVEL SECURITY');
            DB::statement('REVOKE ALL ON TABLE public.skills FROM anon, authenticated');
            DB::statement('GRANT SELECT ON TABLE public.skills TO anon, authenticated');
            DB::statement('CREATE POLICY skills_public_read ON public.skills FOR SELECT TO anon, authenticated USING (is_visible = true)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
