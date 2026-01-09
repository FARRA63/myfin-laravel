@extends('layouts.app')

@section('content')
<h4>Edit Expenses</h4>

<form method="POST" action="{{ route('expenses.update', $expense->id) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control mb-2">
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}"
            {{ $expense->category_id == $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Date</label>
    <input type="date" name="date"value="{{ $expense->date }}"class="form-control mb-2">
</div>

<div class="mb-3">
    <label>Amount</label>
    <input type="number" name="amount"value="{{ $expense->amount }}"class="form-control mb-2">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control mb-2">{{ $expense->description }}</textarea>
</div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
