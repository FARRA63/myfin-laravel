@extends('layouts.app')

@section('content')
<h4>Edit Income</h4>

<form method="POST" action="{{ route('incomes.update', $income->id) }}">
    @csrf
    @method('PUT')
<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control">
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}"
            {{ $income->category_id == $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Date</label>
<input type="date" name="date"value="{{ $income->date }}"class="form-control">
</div>

<div class="mb-3">
    <label>Amount</label>
        <input type="number" name="amount"value="{{ $income->amount }}"class="form-control" required>
</div>

<div class="mb-3">
    <label>Description</label>
        <input type="text" name="description"value="{{ $income->description }}"class="form-control" required>
</div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('incomes.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
