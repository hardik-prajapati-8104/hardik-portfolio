@extends('errors.layout')
@section('code', '404')
@section('title', 'Page not found')
@section('message', $exception->getMessage() ?: 'The page you are looking for does not exist or has been moved.')
