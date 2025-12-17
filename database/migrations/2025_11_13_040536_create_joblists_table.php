<?php

use App\Models\Client;
use App\Models\Country;
use App\Models\Location;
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
        Schema::create('joblists', function (Blueprint $table) {
            $table->id();
            $table->string('job_id')->unique();
            $table->string('job_title',100);
            $table->text('job_description');
            $table->decimal('budget',10,2);
            $table->date('deadline');
            $table->string('category');
            $table->json('skills');
            $table->foreignIdFor(Country::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Location::class)->constrained()->cascadeOnDelete();
            $table->string('job_type');
            $table->string('job_attachment')->nullable();
            $table->foreignIdFor(Client::class)->constrained()->cascadeOnDelete();
            $table->integer('max_bids');
            $table->integer('available_bids');
            $table->enum('status',['Open','Assigned'])->default('Open');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('joblists');
    }
};
