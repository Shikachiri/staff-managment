@extends('layouts.app')

@section('title', 'Staff Directory - Staff Management')
@section('header', 'Staff Directory')

@section('content')
    @include('partials.staff-table-section', [
        'filterAction' => route('staff.index'),
        'showAddButton' => true,
        'useModals' => false,
    ])
@endsection
