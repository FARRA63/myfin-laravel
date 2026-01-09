@extends('layouts.app')

@section('content')
<h4>Category</h4>

{{-- ADD --}}
<form method="POST" action="{{ route('categories.store') }}" class="mb-3">
    @csrf
    <div class="row g-2">
        <div class="col">
            <input type="text" name="name" class="form-control" placeholder="Category name" required>
        </div>
        <div class="col">
            <select name="type" class="form-control" required>
                <option value="">Type</option>
                <option value="income">Income</option>
                <option value="expense">Expense</option>
            </select>
        </div>
        <div class="col">
            <button class="btn btn-primary">Add</button>
        </div>
    </div>
</form>

{{-- TABLE --}}
<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Type</th>
        <th width="180">Action</th>
    </tr>

    @foreach ($categories as $cat)
    <tr>
        <form method="POST" action="{{ route('categories.update', $cat->id) }}">
            @csrf
            @method('PUT')
            <td>
                <input type="text" name="name" value="{{ $cat->name }}" class="form-control">
            </td>
            <td>
                <select name="type" class="form-control">
                    <option value="income" {{ $cat->type=='income'?'selected':'' }}>Income</option>
                    <option value="expense" {{ $cat->type=='expense'?'selected':'' }}>Expense</option>
                </select>
            </td>
            <td class="d-flex gap-2">
                <button class="btn btn-warning btn-sm">Save</button>
        </form>

        <form method="POST" action="{{ route('categories.destroy', $cat->id) }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
            </td>
    </tr>
    @endforeach
</table>
@endsection
