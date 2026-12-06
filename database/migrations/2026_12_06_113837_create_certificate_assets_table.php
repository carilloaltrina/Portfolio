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
        if (Schema::hasTable('certificate_assets')) {
            return;
        }

        Schema::create('certificate_assets', function (Blueprint $table) {
            $table->id();
            $table->string('storage_path')->unique();
            $table->string('alt_text')->nullable();
            $table->text('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.certificate_assets ENABLE ROW LEVEL SECURITY');
            DB::statement('REVOKE ALL ON TABLE public.certificate_assets FROM anon, authenticated');
            DB::statement('GRANT SELECT ON TABLE public.certificate_assets TO anon, authenticated');
            DB::statement('CREATE POLICY certificate_assets_public_read ON public.certificate_assets FOR SELECT TO anon, authenticated USING (is_visible = true)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_assets');
    }
};
