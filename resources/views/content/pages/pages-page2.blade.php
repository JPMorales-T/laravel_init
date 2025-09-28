@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Page 2')

@section('content')
<h4>Formulario de ficheros</h4>
<div class="row">
    <div class="col-md-12">
        <form method="POST" enctype="multipart/form-data" id="upload-file" action="{{url('file/store')}}">
            @csrf
        <div class="row">

           <div class="col-md-12"> 
            <div class="form-group">
                <input type="file" name="file" placeholder="Elije un fichero" id="file">
                @error('file')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
           </div>
           <div class="col-md-12">
            <button type="submit" class="btn btn-primary" id="submit">Submit</button>
           </div>

        </div>
        
        </form>

    </div>

</div>
<div class="row">
    <div class="col-lg-12">
        <table>
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Path</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($ficheros as $file)
                    <tr>
                    <td>{{ $file->name }}</td>
                    <td>{{ $file->file }}</td>
                    <td>
                    <a href="{{ $file->path }}">Descargar</a>
                    </td>
                </tr>

                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection
