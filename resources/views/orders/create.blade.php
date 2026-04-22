@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')

<h2 class="mb-3">Transaksi Order</h2>

<form method="POST" action="/order">
    @csrf

    <div id="items">

        <div class="row mb-2">
            <div class="col-md-6">
                <select name="items[0][product_id]" class="form-control">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->name }} (Stock: {{ $p->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <input type="number" name="items[0][qty]" class="form-control" placeholder="Qty">
            </div>
        </div>

    </div>

    <button type="button" onclick="addItem()" class="btn btn-secondary">
        + Tambah Item
    </button>

    <br><br>

    <button class="btn btn-success">Submit Transaksi</button>

</form>

<script>
let index = 1;

function addItem() {
    let html = `
    <div class="row mb-2">
        <div class="col-md-6">
            <select name="items[${index}][product_id]" class="form-control">
                @foreach($products as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->name }} (Stock: {{ $p->stock }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <input type="number" name="items[${index}][qty]" class="form-control" placeholder="Qty">
        </div>
    </div>
    `;

    document.getElementById('items').insertAdjacentHTML('beforeend', html);
    index++;
}
</script>

@endsection