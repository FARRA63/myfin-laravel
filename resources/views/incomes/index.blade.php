@extends('layouts.app')

@section('content')
<h4>Income</h4>

<a href="{{ route('incomes.create') }}" class="btn btn-primary mb-3">
    + Add Income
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
    <tr>
        <th>Date</th>
        <th>Category</th>
        <th>Amount</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    @foreach($incomes as $income)
    <tr>
        <td>{{ $income->date }}</td>
        <td>{{ $income->category->name }}</td>
        <td>Rp {{ number_format($income->amount) }}</td> 
        <td>{{ $income->description }}</td>
        <td>
            <a href="{{ route('incomes.edit', $income->id) }}" class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('incomes.destroy', $income->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus?')">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
