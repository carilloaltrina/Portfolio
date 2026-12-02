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
        Schema::create('project_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('asset_type')->default('image');
            $table->string('storage_path');
            $table->string('alt_text')->nullable();
            $table->text('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.project_assets ENABLE ROW LEVEL SECURITY');
            DB::statement('REVOKE ALL ON TABLE public.project_assets FROM anon, authenticated');
            DB::statement('GRANT SELECT ON TABLE public.project_assets TO anon, authenticated');
            DB::statement('CREATE POLICY project_assets_public_read ON public.project_assets FOR SELECT TO anon, authenticated USING (EXISTS (SELECT 1 FROM public.projects WHERE projects.id = project_assets.project_id AND projects.is_published = true))');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_assets');
    }
};
