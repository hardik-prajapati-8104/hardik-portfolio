@extends('errors.layout')
@section('code', '419')
@section('title', 'Session expired')
@section('message', $exception->getMessage() ?: 'Your session has expired. Please refresh the page and try again.')
