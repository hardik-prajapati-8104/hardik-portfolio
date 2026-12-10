@extends('errors.layout')
@section('code', '500')
@section('title', 'Something went wrong')
@section('message', $exception->getMessage() ?: 'An unexpected error occurred. Our team has been notified.')
