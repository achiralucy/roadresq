<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infrastructure_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('damage_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('infrastructure_category_id')->constrained();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // nomor laporan, contoh RRQ-20261208-0001
            $table->foreignId('reporter_id')->constrained('users');
            $table->foreignId('infrastructure_category_id')->constrained();
            $table->foreignId('damage_category_id')->constrained();
            $table->string('title');
            $table->text('description');
            $table->string('urgency', 10);  // rendah, sedang, tinggi
            $table->string('status', 30)->default('menunggu_verifikasi')->index();
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('archived_at')->nullable()->index();
            $table->foreignId('archived_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('report_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->string('file_path');
            $table->string('image_type', 12); // initial / completion
            $table->string('mime_type', 30);
            $table->unsignedInteger('file_size');
            $table->timestamp('uploaded_at')->useCurrent();
        });

        Schema::create('report_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained();
            $table->foreignId('field_supervisor_id')->constrained('users');
            $table->foreignId('assigned_by_dinas_id')->constrained('users');
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamp('ended_at')->nullable();
            $table->foreignId('ended_by')->nullable()->constrained('users');
            $table->string('assignment_note')->nullable();
            $table->index(['field_supervisor_id', 'ended_at']);
        });

        Schema::create('report_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained();
            $table->foreignId('actor_id')->constrained('users');
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->text('note')->nullable();
            $table->boolean('is_internal')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('report_priority_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained();
            $table->foreignId('actor_id')->constrained('users');
            $table->string('old_urgency', 10);
            $table->string('new_urgency', 10);
            $table->text('reason');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('report_archive_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained();
            $table->foreignId('actor_id')->constrained('users');
            $table->string('action', 10); // archive / restore
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('report_id')->nullable()->constrained();
            $table->string('type', 30);
            $table->string('title');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('email_notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('report_id')->nullable()->constrained();
            $table->string('event_type', 30); // status_changed / assignment_created
            $table->string('delivery_status', 10); // sent / failed
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->useCurrent();
        });

        Schema::create('system_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['system_configurations', 'email_notification_logs', 'app_notifications', 'report_archive_histories',
            'report_priority_histories', 'report_status_histories', 'report_assignments', 'report_images',
            'reports', 'damage_categories', 'infrastructure_categories'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
