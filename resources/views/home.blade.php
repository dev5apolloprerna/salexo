@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        {{--  <div class="auth-one-bg-position auth-one-bg" id="auth-particles" style="height: 600px">
            <div class="bg-overlay"></div>

            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>  --}}

        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col">

                        <div class="h-100">
                            <div class="row mb-3 pb-1">
                                <div class="col-12">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="flex-grow-1">
                                            {{--  <h4 class="fs-16 mb-1">Admin Login</h4>  --}}
                                        </div>

                                    </div><!-- end card header -->
                                </div>
                                <!--end col-->
                            </div>
                            <!--end row-->

                            <div class="row g-3 mb-4 text-white">
                                <div class="col-md-4">
                                    <a href="{{ route('reports.subscription.expired') }}">
                                        <div class="card  text-center p-3 text-white" style="background:#c0504d;">
                                            <div class="card-title">
                                                <h5>Expired Subscriptions</h5>
                                            </div>
                                            <div class="icon-box">
                                                <i class="fa-solid fa-building-circle-xmark"></i>
                                            </div>

                                            <div class="card-foot d-flex justify-content-between">
                                                <div class="col-lg-6 enter-btn">
                                                    View
                                                </div>
                                                <div class="col-lg-6">
                                                    {{ $expiredCompaniesCount }}
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <script>
                            document.write(new Date().getFullYear())
                        </script> © {{ env('APP_NAME') }}
                    </div>

                </div>
            </div>
        </footer>
    </div>
    <!-- end main content-->


@endsection
