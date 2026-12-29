Schema::create('loan_details', function (Blueprint $table) {
    $table->id();
    $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
    $table->foreignId('book_id')->constrained()->restrictOnDelete();
    $table->unsignedInteger('qty');
    $table->enum('condition_return', ['GOOD', 'DAMAGED', 'LOST'])->nullable();
    $table->timestamps();
});