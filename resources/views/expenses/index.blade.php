@extends('layouts.app')

@section('content')
<h4 class="mb-3">Expense</h4>

<a href="{{ route('expenses.create') }}" class="btn btn-primary mb-3">
    + Add Expense
</a>

<form method="GET" class="row g-2 mb-3">

    <div class="col-md-3">
        <select name="month" class="form-control">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                    {{ date('F', mktime(0,0,0,$m,1)) }}
                </option>
            @endfor
        </select>
    </div>

    <div class="col-md-3">
        <select name="year" class="form-control">
            @for ($y = now()->year; $y >= now()->year - 5; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endfor
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<table class="table table-bordered">
<thead class="table-light">
<tr>
    <th>Date</th>
    <th>Category</th>
    <th>Amount</th>
    <th>Description</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
@foreach($expenses as $exp)
<tr>
    <td>{{ $exp->date }}</td>
    <td>{{ $exp->category->name ?? '-' }}</td>
    <td>Rp {{ number_format($exp->amount) }}</td>
    <td>{{ $exp->description }}</td>
    <td>
        <a href="{{ route('expenses.edit',$exp->id) }}"
           class="btn btn-sm btn-warning">Edit</a>

        <form action="{{ route('expenses.destroy',$exp->id) }}"
              method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger"
                onclick="return confirm('Delete this expense?')">
                Delete
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
@endsection
