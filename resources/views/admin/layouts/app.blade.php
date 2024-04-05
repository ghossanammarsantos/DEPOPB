<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Robust admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template.">
    <meta name="keywords" content="admin template, robust admin template, dashboard template, flat admin template, responsive admin template, web app, crypto dashboard, bitcoin dashboard">
    <meta name="author" content="PIXINVENT">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Depo Online</title>
    <link rel="apple-touch-icon" href="{{ url('app-assets') }}/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('app-assets') }}/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CMuli:300,400,500,700" rel="stylesheet">
    <!-- BEGIN VENDOR CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/vendors.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/vendors/css/charts/jquery-jvectormap-2.0.3.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/vendors/css/charts/morris.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/vendors/css/extensions/unslider.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/vendors/css/weather-icons/climacons.min.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/vendors/css/forms/selects/selectivity-full.min.css">
    <!-- END VENDOR CSS-->
    <!-- BEGIN ROBUST CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/app.css">
    <!-- END ROBUST CSS-->
    <!-- BEGIN Page Level CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/plugins/forms/selectivity/selectivity.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/plugins/calendars/clndr.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/core/colors/palette-climacon.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/pages/users.css">
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/vendors/css/forms/selects/select2.min.css">
    <!-- END Page Level CSS-->
    <!-- BEGIN Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('app-assets') }}/css/style.css">
    <!-- END Custom CSS-->
    <style>
        .pagination .page-link {
            border: 0px;
            background-color: #E4F7FF;
        }
    </style>
    @yield('head')
</head>

<body class="vertical-layout vertical-menu 2-columns   menu-expanded fixed-navbar" data-open="click"
    data-menu="vertical-menu" data-col="2-columns">
    @yield('modal')
    <!-- fixed-top-->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu fixed-top navbar-dark bg-gradient-x-dark">
        <div class="navbar-wrapper">
            <div class="navbar-header">
                <ul class="nav navbar-nav flex-row">
                    <li class="nav-item mobile-menu d-md-none mr-auto"><a
                            class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i
                                class="ft-menu font-large-1"></i></a></li>
                    <li class="nav-item"><a class="navbar-brand"
                            href="{{ url('app-assets') }}/html/ltr/vertical-menu-template/index.html"><img
                                class="brand-logo" alt="robust admin logo"
                                src="{{ url('app-assets') }}/images/logo/logo-light-sm.png">
                            <h3 class="brand-text">Depo Admin</h3>
                        </a></li>
                    <li class="nav-item d-md-none"><a class="nav-link open-navbar-container" data-toggle="collapse"
                            data-target="#navbar-mobile"><i class="fa fa-ellipsis-v"></i></a></li>
                </ul>
            </div>
            <div class="navbar-container content">
                <div class="collapse navbar-collapse" id="navbar-mobile">
                    <ul class="nav navbar-nav mr-auto float-left">
                        <li class="nav-item d-none d-md-block"><a class="nav-link nav-menu-main menu-toggle hidden-xs"
                                href="#"><i class="ft-menu"> </i></a></li>
                    </ul>
                    <ul class="nav navbar-nav float-right">
                        <li class="dropdown dropdown-user nav-item"><a
                                class="dropdown-toggle nav-link dropdown-user-link" href="#"
                                data-toggle="dropdown">
                                <span class="avatar avatar-online"><img src="{{ url('app-assets') }}/images/portrait/small/avatar-s-1.png" alt="avatar"><i></i></span>
                                @if(Auth::check())
                                    <span class="user-name">{{ Auth::user()->name }}</span>
                                @endif
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="user-profile.html"><i class="ft-user"></i> Edit Profile</a>
                                <a class="dropdown-item" href="email-application.html"><i class="ft-mail"></i> MyInbox</a>
                                <a class="dropdown-item" href="user-cards.html"><i class="ft-check-square"></i> Task</a>
                                <a class="dropdown-item" href="chat-application.html"><i class="ft-message-square"></i> Chats</a>
                                <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <!-- ////////////////////////////////////////////////////////////////////////////-->


    <div class="main-menu menu-fixed menu-dark menu-accordion    menu-shadow " data-scroll-to-active="true">
        <div class="main-menu-content">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
                <li class="active nav-item"><a href="{{ url('/') }}"><i class="icon-home"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Dashboard</span><span
                            class="badge badge badge-pill badge-danger float-right mr-2">2.1</span></a></li>
                <li class=" navigation-header"><span data-i18n="nav.category.layouts">Master Data</span><i
                        class="ft-more-horizontal ft-minus" data-toggle="tooltip" data-placement="right"
                        data-original-title="Layouts"></i></li>
                <li class=" nav-item"><a href="index.html"><i class="fa fa-database"></i><span class="menu-title"
                            data-i18n="nav.dash.main">Master Data</span><span
                            class="badge badge badge-info badge-pill float-right mr-2">5</span></a>
                    <ul class="menu-content">
                        <li><a class="menu-item" href="{{ url('admin/datamaster/datakapal') }}"
                                data-i18n="nav.menu_levels.second_level">Data Kapal</a></li>
                        <li><a class="menu-item" href="{{ url('admin/datamaster/datagudang') }}"
                                data-i18n="nav.menu_levels.second_level_child.main">Data Gudang</a></li>
                        <li><a class="menu-item" href="{{ url('admin/datamaster/datacontainer') }}"
                                data-i18n="nav.menu_levels.second_level_child.main">Data Container</a></li>
                        <li><a class="menu-item" href="{{ url('admin/datamaster/datacustomer') }}"
                                data-i18n="nav.menu_levels.second_level_child.main">Data Customer</a></li>
                        <li><a class="menu-item" href="{{ url('admin/datamaster/datatarif') }}"
                                data-i18n="nav.menu_levels.second_level_child.main">Data Tarif</a></li>
                    </ul>
                </li>
                <li class=" nav-item"><a href="#"><i class="icon-user"></i><span class="menu-title"
                            data-i18n="nav.templates.main">User Setting</span></a>
                    <ul class="menu-content">
                        <li><a class="menu-item" href="{{ url('datamaster/datakapal') }}"
                                data-i18n="nav.menu_levels.second_level">User list</a></li>
                        <li><a class="menu-item" href="{{ url('datamaster/datakapal') }}"
                                data-i18n="nav.menu_levels.second_level">Change password</a></li>
                    </ul>
                </li>

                <li class=" navigation-header"><span data-i18n="nav.category.general">OPERATION</span><i
                        class="ft-more-horizontal ft-minus" data-toggle="tooltip" data-placement="right"
                        data-original-title="General"></i>
                </li>

                <li class="nav-item"><a href="{{ url('admin/annimport') }}"><i class="fa fa-bullhorn"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Ann Import</span></a></li>
                <li class="nav-item"><a href="{{ url('admin/survey') }}"><i class="fa fa-child"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Survey</span></a></li>
                <li class="nav-item"><a href="{{ url('admin/workorder') }}"><i class="fa fa-desktop"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Work Order</span></a></li>

                <li class=" navigation-header"><span data-i18n="nav.category.general">GATE</span><i
                        class="ft-more-horizontal ft-minus" data-toggle="tooltip" data-placement="right"
                        data-original-title="General"></i>
                </li>

                <li class="nav-item"><a href="{{ url('admin/gatein') }}"><i class="fa fa-mail-reply"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Gate IN</span></a></li>
                <li class="nav-item"><a href="{{ url('admin/gateout') }}"><i class="fa fa-mail-forward"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Gate OUT</span></a></li>


                <li class=" navigation-header"><span data-i18n="nav.category.general">Finance</span><i
                        class="ft-more-horizontal ft-minus" data-toggle="tooltip" data-placement="right"
                        data-original-title="General"></i>
                </li>
                <li class="nav-item"><a href="{{ url('admin/billing') }}"><i class="fa fa-tags"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Billing</span></a></li>
                <li class="nav-item"><a href="{{ url('admin/payment') }}"><i class="fa fa-money"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Payment</span></a></li>

                <li class=" navigation-header"><span data-i18n="nav.category.general">Report</span><i
                        class="ft-more-horizontal ft-minus" data-toggle="tooltip" data-placement="right"
                        data-original-title="General"></i>
                </li>
                <li class="nav-item"><a href="{{ url('admin/reportin') }}"><i class="fa fa-file"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Report In</span></a></li>
                <li class="nav-item"><a href="{{ url('admin/reportcustomer') }}"><i class="fa fa-file"></i><span
                            class="menu-title" data-i18n="nav.changelog.main">Report by Customer</span></a></li>



                <!-- <li class=" navigation-header"><span data-i18n="nav.category.general">WAREHOUSE</span><i class="ft-more-horizontal ft-minus" data-toggle="tooltip" data-placement="right" data-original-title="General"></i>
          </li>
          <li class=" nav-item"><a href="{{ url('Workorder') }}"><i class="icon-book-open"></i><span class="menu-title" data-i18n="nav.rickshaw_charts.main">Work Order</span></a>
          </li>

          <li class=" nav-item"><a href="#"><i class="icon-share-alt"></i><span class="menu-title" data-i18n="nav.maps.main">Release Of Goods</span></a>
            <ul class="menu-content">
              <li><a class="menu-item" href="#" data-i18n="nav.maps.google_maps.main">Settles</a></li>
              <li><a class="menu-item" href="#" data-i18n="nav.maps.vector_maps.main">First 7 Days</a></li>
            </ul>
          </li>
          <li class=" nav-item"><a href="rickshaw-charts.html"><i class="icon-map"></i><span class="menu-title" data-i18n="nav.rickshaw_charts.main">Rent a Warehouse</span></a>
          </li>
          <li class=" navigation-header"><span data-i18n="nav.category.support">Support</span><i class="ft-more-horizontal ft-minus" data-toggle="tooltip" data-placement="right" data-original-title="Support"></i>
          </li>
          <li class=" nav-item"><a href="http://support.pixinvent.com/"><i class="icon-support"></i><span class="menu-title" data-i18n="nav.support_raise_support.main">Raise Support</span></a>
          </li>
          <li class=" nav-item"><a href="https://pixinvent.com/robust-bootstrap-admin-template/documentation"><i class="icon-notebook"></i><span class="menu-title" data-i18n="nav.support_documentation.main">Documentation</span></a>
          </li> -->
            </ul>
        </div>
    </div>

    @yield('content')

    <footer class="footer footer-static footer-light navbar-border">
        <p class="clearfix blue-grey lighten-2 text-sm-center mb-0 px-2"><span
                class="float-md-left d-block d-md-inline-block">Copyright &copy; 2024 <a
                    class="text-bold-800 grey darken-2" target="_blank">PMO & IT </a>, All rights reserved.
            </span><span class="float-md-right d-block d-md-inline-blockd-none d-lg-block">Hand-crafted & Made with <i
                    class="ft-heart pink"></i></span></p>
    </footer>

    <script>
        function showConfirmation() {
            $('#confirmationModal').modal('show');
        }

        function submitForm() {
            $('#deleteForm').submit();
        }
    </script>



    <!-- BEGIN VENDOR JS-->
    <script src="{{ url('app-assets') }}/vendors/js/vendors.min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/forms/select/selectivity-full.min.js"></script>
    <!-- BEGIN VENDOR JS-->
    <!-- BEGIN PAGE VENDOR JS-->
    <script src="{{ url('app-assets') }}/vendors/js/extensions/jquery.knob.min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/charts/raphael-min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/charts/morris.min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/charts/chartist.min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/charts/chartist-plugin-tooltip.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/charts/chart.min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/charts/jquery.sparkline.min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/extensions/moment.min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/extensions/underscore-min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/extensions/clndr.min.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/extensions/unslider-min.js"></script>
    <!-- END PAGE VENDOR JS-->
    <!-- BEGIN ROBUST JS-->
    <script src="{{ url('app-assets') }}/js/core/app-menu.js"></script>
    <script src="{{ url('app-assets') }}/js/core/app.js"></script>
    <script src="{{ url('app-assets') }}/vendors/js/forms/select/select2.full.min.js"></script>
    <!-- END ROBUST JS-->
    <!-- BEGIN PAGE LEVEL JS-->
    <script src="{{ url('app-assets') }}/js/scripts/pages/dashboard-project.js"></script>
    <script src="{{ url('app-assets') }}/js/scripts/forms/select/form-selectivity.js"></script>
    <script src="{{ url('app-assets') }}/js/scripts/forms/select/form-select2.js"></script>
    <!-- END PAGE LEVEL JS-->
    @yield('script')
</body>

</html>
