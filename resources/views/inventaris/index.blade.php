@extends('inventaris.layout')
 
@section('content')
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Manajemen Inventaris</h2>
        </div>
        <div class="col-md-6 text-end">
            <a class="btn btn-success" href="{{ route('inventaris.create') }}"> Tambah Barang Baru</a>
        </div>
    </div>
   
    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
   
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Lokasi</th>
            <th width="280px">Aksi</th>
        </tr>
        @foreach ($inventaris as $item)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $item->kode_barang }}</td>
            <td>{{ $item->nama_barang }}</td>
            <td>{{ $item->jumlah }}</td>
            <td>{{ $item->kondisi }}</td>
            <td>{{ $item->lokasi }}</td>
            <td>
                <form action="{{ route('inventaris.destroy',$item->id) }}" method="POST">
   
                    <a class="btn btn-info" href="{{ route('inventaris.show',$item->id) }}">Show</a>
    
                    <a class="btn btn-primary" href="{{ route('inventaris.edit',$item->id) }}">Edit</a>
   
                    @csrf
                    @method('DELETE')
      
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
  
    {!! $inventaris->links() !!}
      
@endsection
