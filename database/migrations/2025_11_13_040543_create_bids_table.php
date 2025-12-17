<?php

use App\Models\Freelancer;
use App\Models\Joblist;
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
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Joblist::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Freelancer::class)->constrained()->cascadeOnDelete();
            $table->decimal('bid_amount',10,2);
            $table->text('proposal');
            $table->integer('estimated_hours')->nullable();
            $table->enum('status',['Accepted','Rejected', 'Pending'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
