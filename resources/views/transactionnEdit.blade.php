<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>Edit Transaction | MoneyFlow</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --primary-dark: #4f46e5;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #94a3b8;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f9;
            color: var(--dark);
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand, .nav-link {
            color: white !important;
            font-weight: 600;
        }

        .navbar-brand {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }

        .navbar-brand i {
            margin-right: 10px;
        }

        .nav-link.active {
            position: relative;
        }

        .nav-link.active:after {
            content: '';
            position: absolute;
            left: 0.75rem;
            right: 0.75rem;
            bottom: 5px;
            height: 3px;
            background-color: white;
            border-radius: 3px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .form-card {
            max-width: 600px;
            margin: 0 auto;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 1.5rem;
            border-bottom: none;
        }

        .card-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
        }

        .btn-outline-secondary {
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
        }

        .transaction-type-option {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 0.5rem;
        }

        .transaction-type-option:hover {
            background-color: #f8fafc;
        }

        .transaction-type-option.selected {
            border-color: var(--primary);
            background-color: rgba(99, 102, 241, 0.05);
        }

        .transaction-type-option input[type="radio"] {
            margin-right: 0.75rem;
        }

        .transaction-type-option.income.selected {
            border-color: var(--success);
            background-color: rgba(16, 185, 129, 0.05);
        }

        .transaction-type-option.expense.selected {
            border-color: var(--danger);
            background-color: rgba(239, 68, 68, 0.05);
        }

        .type-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
        }

        .type-icon.income {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .type-icon.expense {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .section-title {
            position: relative;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .section-title:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            border-radius: 2px;
        }

        .btn-outline-light {
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-outline-light:hover {
            background-color: white;
            color: var(--primary) !important;
        }

        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-cash-stack"></i> MoneyFlow
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('dashboard')}}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{url('showTransaction')}}">
                            <i class="bi bi-list-check me-1"></i> Transactions
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <form action="{{ url('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="section-title mb-0">
                <i class="bi bi-pencil-square me-2"></i> Edit Transaction
            </h3>
            <a href="{{ url('showTransaction') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Transactions
            </a>
        </div>

        <div class="card form-card">
            <div class="card-header">
                <h5 class="mb-0">Update Transaction Details</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('transaction.update', $transaction->id_transaction) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Transaction Type</label>
                        <div id="transactionTypeOptions">
                            <div class="transaction-type-option income {{ $transaction->transaction_type === 'income' ? 'selected' : '' }}" onclick="selectType('income')">
                                <input type="radio" name="transactionType" value="income" id="income" {{ $transaction->transaction_type === 'income' ? 'checked' : '' }} required>
                                <div class="type-icon income">
                                    <i class="bi bi-arrow-down-circle"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Income</h6>
                                    <small class="text-muted">Money coming in</small>
                                </div>
                            </div>
                            <div class="transaction-type-option expense {{ $transaction->transaction_type === 'expense' ? 'selected' : '' }}" onclick="selectType('expense')">
                                <input type="radio" name="transactionType" value="expense" id="expense" {{ $transaction->transaction_type === 'expense' ? 'checked' : '' }} required>
                                <div class="type-icon expense">
                                    <i class="bi bi-arrow-up-circle"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Expense</h6>
                                    <small class="text-muted">Money going out</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="amount" class="form-label">Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" min="0" class="form-control" id="amount" name="amount"
                                   value="{{ old('amount', $transaction->amount) }}" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <input type="text" class="form-control" id="description" name="description"
                               value="{{ old('description', $transaction->description) }}" placeholder="Enter transaction description" required>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ url('showTransaction') }}" class="btn btn-outline-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Update Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="bg-white py-4 mt-5">
        <div class="container text-center text-muted">
            <p class="mb-0">© 2023 MoneyFlow. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>
    <script>
        function selectType(type) {
            // Remove selected class from all options
            document.querySelectorAll('.transaction-type-option').forEach(option => {
                option.classList.remove('selected');
            });

            // Add selected class to clicked option
            document.querySelector(`.transaction-type-option.${type}`).classList.add('selected');

            // Check the corresponding radio button
            document.getElementById(type).checked = true;
        }

        // Initialize form with current values
        document.addEventListener('DOMContentLoaded', function() {
            // The form should already be initialized with the current transaction values
            // This is handled by the Laravel form population
        });
    </script>
</body>

</html>
