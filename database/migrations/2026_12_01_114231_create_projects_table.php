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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary', 280);
            $table->text('description')->nullable();
            $table->string('category')->default('Other');
            $table->string('client_name')->nullable();
            $table->string('project_url')->nullable();
            $table->date('completed_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.projects ENABLE ROW LEVEL SECURITY');
            DB::statement('REVOKE ALL ON TABLE public.projects FROM anon, authenticated');
            DB::statement('GRANT SELECT ON TABLE public.projects TO anon, authenticated');
            DB::statement('CREATE POLICY projects_public_read ON public.projects FOR SELECT TO anon, authenticated USING (is_published = true)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
