@extends('layouts.admin.master')
@section('content')
<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Quotation Details</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.messages') }}">Quotation</a></li>
              <li class="breadcrumb-item active">Quotation Details</li>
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


              <div class="card-body p-0">
                <div class="mailbox-read-info">
                  <h5>Name : {{ $data->name }}</h5>
                  <h6>From: {{ $data->email }}
                  <h6>Call: {{ $data->phone }}
                    @if (!empty($data->company))
                      <h6>Company Name: {{ $data->company }}
                    @endif
                  <h6>Requirement: {{ $data->requirement }}
                  <h6>Address: {{ $data->address }}
                    <span class="mailbox-read-time float-right">{{ \Carbon\Carbon::parse($data->created_at)->format('d M Y m:h:s')}}
                    </span></h6>
                </div>

                <div class="mailbox-read-message">
                  <p>{!! $data->message !!}</p>
                </div>
              </div>
            </div>
            
          </div>

          <div class="row">
            <div class="col-12 col-sm-6 col-md-12 d-flex align-items-stretch">
              <a href="{{ URL::previous() }}" class="btn btn-primary" style=""> <i class="fa fa-arrow-left"></i> Go Back</a>
              
            </div>
          </div>
        </div>
        <!-- /.row -->
        </div><!-- /.container-fluid -->
      </section>


</div>


@endsection    