@extends('layouts.app')

@section('content_header_title')
    New Bus Fees Create
@endsection

@section('content_body')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{route('bus-fees.store')}}" method="post">
        @csrf
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Route</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($routes as $route)
                    <tr>
                        <td>
                            {{$route->address}}
                            <input type="hidden" name="routes[]" value="{{$route->address}}">
                        </td>
                        <td>
                            <input type="text" 
                                name="amounts[]" 
                                class="form-control"
                                value="{{ $busFees[$route->address] ?? '' }}"
                                min=0>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2">
                        <input type="submit" value="Save" class="btn btn-primary">
                    </td>
                </tr>
            </tfoot>
        </table>
    </form>
@endsection