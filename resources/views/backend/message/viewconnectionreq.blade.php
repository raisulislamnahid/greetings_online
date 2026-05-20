@extends('layouts.admin.master')
@section('content')
<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Read Message</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.messages') }}">Contact Messages</a></li>
              <li class="breadcrumb-item active">Read</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <section class="content">
        <div class="container-fluid">
          <div class="row">
            <!-- /.col -->
          <div class="col-md-12">
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h3 class="card-title">Read Contact message</h3>

              </div>
              <!-- /.card-header -->
              <div class="card-body p-0">
                <div class="mailbox-read-info">
                  <h5>Name : {{ $data->name }}</h5>
                  <h6>From: {{ $data->email }}
                  <h6>Call: {{ $data->phone }}
                    <span class="mailbox-read-time float-right">{{ \Carbon\Carbon::parse($data->created_at)->format('d M Y m:h:s')}}
                    </span></h6>
                </div>

                <!-- /.mailbox-controls -->
                <div class="mailbox-read-message">
                  {{-- <p>Hello John,</p> --}}
  
                  <p>{!! $data->message !!}</p>
                </div>
                <!-- /.mailbox-read-message -->
              </div>


            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
        </div><!-- /.container-fluid -->
      </section>


</div>


@endsection    