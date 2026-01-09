@extends('layouts.app')

@section('content')
<h4>Add Expense</h4>

<form method="POST" action="{{ route('expenses.store') }}">
    @csrf

<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control" required>
        <!-- option kosong / placeholder -->
        <option value="" disabled selected>
            -- Select Category --
        </option>

        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
</div>


<div class="mb-3">
    <label>Date</label>
    <input type="date" name="date" class="form-control" required>
</div>


    <div class="mb-3">
        <label>Amount</label>
        <input type="number" name="amount" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <input type="text" name="description" class="form-control" required>
    </div>

    <button class="btn btn-primary">Save</button>
    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
