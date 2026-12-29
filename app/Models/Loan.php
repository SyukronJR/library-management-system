Schema::create('loans', function (Blueprint $table) {
    $table->id();
    $table->string('loan_code')->unique();
    $table->foreignId('member_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->date('loan_date');
    $table->date('due_date');
    $table->date('return_date')->nullable();
    $table->enum('status', ['BORROWED', 'RETURNED', 'OVERDUE'])->default('BORROWED');
    $table->unsignedInteger('fine_amount')->default(0);
    $table->timestamps();
});