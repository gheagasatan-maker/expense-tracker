<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense Tracker</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- PWA Meta Tags --}}
    <meta name="theme-color" content="#0d6efd">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Expenses">

    {{-- PWA Icons --}}
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-1">My Expense Tracker</h2>
    <p class="text-muted mb-4">Track your daily spending</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Add / Edit Form --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5>{{ isset($expense) ? 'Edit Expense' : 'Add New Expense' }}</h5>
            <form method="POST"
                  action="{{ isset($expense) ? route('expenses.update', $expense) : route('expenses.store') }}">
                @csrf
                @if(isset($expense)) @method('PUT') @endif
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="description" class="form-control"
                               placeholder="Description"
                               value="{{ old('description', $expense->description ?? '') }}" required>
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-2">
                        <select name="category" class="form-select">
                            @foreach(['Food','Transport','Utilities','Health','Entertainment','General'] as $cat)
                                <option value="{{ $cat }}"
                                    {{ old('category', $expense->category ?? 'General') === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="amount" class="form-control"
                               placeholder="Amount" step="0.01" min="0.01"
                               value="{{ old('amount', $expense->amount ?? '') }}" required>
                        @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date" class="form-control"
                               value="{{ old('date', $expense->date ?? now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button class="btn btn-primary w-100">
                            {{ isset($expense) ? 'Update' : 'Add' }}
                        </button>
                        @if(isset($expense))
                            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Cancel</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Total --}}
    <div class="alert alert-info fw-bold fs-5">
        💰 Total Expenses: ₱{{ number_format($total, 2) }}
    </div>

    {{-- Expenses Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $exp)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($exp->date)->format('M d, Y') }}</td>
                            <td>{{ $exp->description }}</td>
                            <td><span class="badge bg-secondary">{{ $exp->category }}</span></td>
                            <td>₱{{ number_format($exp->amount, 2) }}</td>
                            <td>
                                <a href="{{ route('expenses.edit', $exp) }}"
                                   class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST"
                                      action="{{ route('expenses.destroy', $exp) }}"
                                      style="display:inline"
                                      onsubmit="return confirm('Delete this expense?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No expenses yet. Add one above!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(reg => console.log('SW registered'))
                .catch(err => console.log('SW failed', err));
        });
    }
</script>
</body>
</html>