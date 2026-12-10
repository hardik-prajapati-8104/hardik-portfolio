@extends('errors.layout')
@section('code', '429')
@section('title', 'Too many requests')
@section('message', $exception->getMessage() ?: 'You are doing that too often. Please wait a moment and try again.')
