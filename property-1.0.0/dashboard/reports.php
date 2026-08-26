<?php

$page_title = "Reports & Analytics";
$current_page = basename(__FILE__);

require_once __DIR__ . "/header.php";

?>

<style>
    /* =========================================================
   REPORTS PAGE - PREMIUM UI
========================================================= */

    .reports-page {
        width: 100%;
    }

    /* =========================================================
   HERO
========================================================= */

    .report-hero {
        position: relative;
        overflow: hidden;
        background:
            linear-gradient(135deg,
                #071827 0%,
                #0b2239 45%,
                #123a5a 100%);

        border-radius: 24px;
        padding: 32px;

        margin-bottom: 25px;

        box-shadow:
            0 18px 45px rgba(7, 24, 39, .18);
    }

    .report-hero::before {
        content: "";
        position: absolute;

        width: 240px;
        height: 240px;

        right: -80px;
        top: -100px;

        border-radius: 50%;

        background:
            rgba(196, 154, 74, .12);
    }

    .report-hero::after {
        content: "";
        position: absolute;

        width: 180px;
        height: 180px;

        right: 100px;
        bottom: -130px;

        border-radius: 50%;

        background:
            rgba(255, 255, 255, .04);
    }

    .report-hero-content {
        position: relative;
        z-index: 2;
    }

    .report-eyebrow {
        color: #e2c27a;

        font-size: 11px;
        font-weight: 800;

        text-transform: uppercase;
        letter-spacing: 2px;

        margin-bottom: 8px;
    }

    .report-title {
        color: #ffffff;

        font-family:
            "Playfair Display",
            Georgia,
            serif;

        font-size: 34px;
        font-weight: 700;

        margin: 0 0 8px;
    }

    .report-description {
        color: #c9d5df;

        font-size: 14px;

        margin: 0;
    }

    .report-actions {
        display: flex;

        gap: 10px;

        flex-wrap: wrap;

        position: relative;
        z-index: 3;
    }

    .report-actions .btn {
        border-radius: 11px;

        padding: 10px 17px;

        font-size: 13px;
        font-weight: 700;
    }

    /* =========================================================
   STATISTICS
========================================================= */

    .report-stat-card {
        height: 100%;

        background: #ffffff;

        border: 1px solid #e7ebf0;

        border-radius: 18px;

        padding: 21px;

        box-shadow:
            0 8px 28px rgba(11, 34, 57, .05);

        transition:
            transform .25s ease,
            box-shadow .25s ease;
    }

    .report-stat-card:hover {
        transform: translateY(-5px);

        box-shadow:
            0 15px 35px rgba(11, 34, 57, .10);
    }

    .report-stat-icon {
        width: 48px;
        height: 48px;

        border-radius: 14px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f7f0df;

        color: #aa7b2f;

        font-size: 21px;

        margin-bottom: 15px;
    }

    .report-stat-value {
        color: #0b2239;

        font-size: 28px;
        font-weight: 800;

        line-height: 1.1;

        margin-bottom: 5px;
    }

    .report-stat-label {
        color: #748094;

        font-size: 13px;
    }

    .report-stat-change {
        margin-top: 9px;

        font-size: 11px;
        font-weight: 700;

        color: #188653;
    }

    .report-stat-change i {
        margin-right: 3px;
    }

    /* =========================================================
   REPORT CARD
========================================================= */

    .report-card {
        height: 100%;

        background: #ffffff;

        border: 1px solid #e7ebf0;

        border-radius: 20px;

        padding: 23px;

        box-shadow:
            0 8px 28px rgba(11, 34, 57, .05);
    }

    .report-card-header {
        display: flex;

        align-items: flex-start;

        justify-content: space-between;

        gap: 15px;

        margin-bottom: 20px;
    }

    .report-card-title {
        color: #0b2239;

        font-size: 17px;
        font-weight: 800;

        margin: 0;
    }

    .report-card-description {
        color: #748094;

        font-size: 12px;

        margin-top: 5px;
    }

    .report-badge {
        flex-shrink: 0;

        background: #f7f0df;

        color: #a87928;

        border-radius: 30px;

        padding: 6px 11px;

        font-size: 10px;
        font-weight: 800;

        text-transform: uppercase;
        letter-spacing: .5px;
    }

    /* =========================================================
   CHART
========================================================= */

    .report-chart {
        position: relative;

        width: 100%;

        height: 340px;
    }

    .report-chart-small {
        position: relative;

        width: 100%;

        height: 320px;
    }

    /* =========================================================
   LOCATION TABLE
========================================================= */

    .location-table-wrapper {
        margin-top: 28px;

        border-top: 1px solid #edf0f4;

        padding-top: 20px;
    }

    .location-table-title {
        color: #0b2239;

        font-size: 14px;
        font-weight: 800;

        margin-bottom: 15px;
    }

    .location-table {
        margin-bottom: 0;
    }

    .location-table thead th {
        color: #7a8696;

        font-size: 10px;
        font-weight: 800;

        text-transform: uppercase;

        letter-spacing: .8px;

        border-bottom: 1px solid #e7ebf0;

        padding-top: 10px;
        padding-bottom: 10px;
    }

    .location-table tbody td {
        color: #34465a;

        font-size: 13px;

        vertical-align: middle;

        border-color: #f0f2f5;

        padding-top: 13px;
        padding-bottom: 13px;
    }

    .location-name {
        color: #0b2239;

        font-weight: 700;
    }

    .location-number {
        font-weight: 800;

        color: #0b2239;
    }

    .location-progress {
        height: 7px;

        background: #edf1f5;

        border-radius: 50px;

        overflow: hidden;
    }

    .location-progress-bar {
        height: 100%;

        background:
            linear-gradient(90deg,
                #a87928,
                #e2c27a);

        border-radius: 50px;
    }

    /* =========================================================
   QUICK INSIGHTS
========================================================= */

    .insight-box {
        background: #f8fafc;

        border: 1px solid #edf0f4;

        border-radius: 15px;

        padding: 17px;

        height: 100%;
    }

    .insight-icon {
        width: 38px;
        height: 38px;

        border-radius: 10px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f7f0df;

        color: #a87928;

        margin-bottom: 10px;
    }

    .insight-title {
        color: #0b2239;

        font-size: 13px;
        font-weight: 800;

        margin-bottom: 4px;
    }

    .insight-text {
        color: #748094;

        font-size: 12px;

        line-height: 1.6;

        margin: 0;
    }

    /* =========================================================
   EMPTY / LOADING
========================================================= */

    .chart-loading {
        position: absolute;

        inset: 0;

        display: flex;

        align-items: center;
        justify-content: center;

        color: #748094;

        font-size: 13px;
    }

    /* =========================================================
   BUTTONS
========================================================= */

    .btn-report-gold {
        background: #c49a4a;

        border: 0;

        color: #ffffff;
    }

    .btn-report-gold:hover {
        background: #a97b2d;

        color: #ffffff;
    }

    .btn-report-outline {
        background: rgba(255, 255, 255, .08);

        border: 1px solid rgba(255, 255, 255, .25);

        color: #ffffff;
    }

    .btn-report-outline:hover {
        background: rgba(255, 255, 255, .16);

        border-color: rgba(255, 255, 255, .4);

        color: #ffffff;
    }

    /* =========================================================
   RESPONSIVE
========================================================= */

    @media (max-width: 1199px) {

        .report-title {
            font-size: 30px;
        }

    }

    @media (max-width: 767px) {

        .report-hero {
            padding: 23px;

            border-radius: 18px;
        }

        .report-title {
            font-size: 26px;
        }

        .report-description {
            font-size: 13px;
        }

        .report-actions {
            width: 100%;
        }

        .report-actions .btn {
            flex: 1;

            min-width: 130px;
        }

        .report-card {
            padding: 18px;

            border-radius: 17px;
        }

        .report-card-header {
            flex-direction: column;
        }

        .report-chart {
            height: 280px;
        }

        .report-chart-small {
            height: 270px;
        }

        .report-stat-value {
            font-size: 25px;
        }

    }

    /* =========================================================
   PRINT
========================================================= */

    @media print {

        .sidebar,
        .topbar,
        .mobile-overlay,
        .report-actions,
        footer {
            display: none !important;
        }

        .main {
            margin-left: 0 !important;
        }

        .content {
            padding: 0 !important;
        }

        .report-hero {
            box-shadow: none !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .report-card,
        .report-stat-card {
            box-shadow: none !important;
        }

        body {
            background: #ffffff !important;
        }

    }
</style>


<div class="reports-page">


    <!-- =====================================================
         HERO
    ====================================================== -->

    <div class="report-hero">

        <div class="report-hero-content
                   d-flex
                   flex-column
                   flex-lg-row
                   align-items-lg-center
                   justify-content-between
                   gap-4">

            <div>

                <div class="report-eyebrow">
                    Business Intelligence
                </div>

                <h1 class="report-title">
                    Reports & Analytics
                </h1>

                <p class="report-description">
                    Understand your listings, customer demand,
                    locations and overall property activity.
                </p>

            </div>


            <div class="report-actions">

                <button type="button" class="btn btn-report-outline" onclick="window.print();">

                    <i class="bi bi-printer me-1"></i>

                    Print Report

                </button>


                <a href="index.php" class="btn btn-report-gold">

                    <i class="bi bi-speedometer2 me-1"></i>

                    Dashboard

                </a>

            </div>

        </div>

    </div>


    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <div class="row g-3 mb-4">


        <!-- TOTAL LISTINGS -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="report-stat-card">

                <div class="report-stat-icon">

                    <i class="bi bi-buildings"></i>

                </div>

                <div class="report-stat-value">
                    35
                </div>

                <div class="report-stat-label">
                    Total Listings
                </div>

                <div class="report-stat-change">

                    <i class="bi bi-arrow-up"></i>

                    12.5% this month

                </div>

            </div>

        </div>


        <!-- INQUIRIES -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="report-stat-card">

                <div class="report-stat-icon">

                    <i class="bi bi-chat-left-text"></i>

                </div>

                <div class="report-stat-value">
                    48
                </div>

                <div class="report-stat-label">
                    Customer Inquiries
                </div>

                <div class="report-stat-change">

                    <i class="bi bi-arrow-up"></i>

                    18.2% this month

                </div>

            </div>

        </div>


        <!-- DEMAND -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="report-stat-card">

                <div class="report-stat-icon">

                    <i class="bi bi-graph-up-arrow"></i>

                </div>

                <div class="report-stat-value">
                    37%
                </div>

                <div class="report-stat-label">
                    Demand Growth
                </div>

                <div class="report-stat-change">

                    <i class="bi bi-arrow-up"></i>

                    Compared with last month

                </div>

            </div>

        </div>


        <!-- LOCATIONS -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="report-stat-card">

                <div class="report-stat-icon">

                    <i class="bi bi-geo-alt"></i>

                </div>

                <div class="report-stat-value">
                    5
                </div>

                <div class="report-stat-label">
                    Top Locations
                </div>

                <div class="report-stat-change">

                    <i class="bi bi-geo"></i>

                    Locations monitored

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         MAIN CHARTS
    ====================================================== -->

    <div class="row g-4">


        <!-- =================================================
             LISTINGS + INQUIRIES
        ================================================== -->

        <div class="col-xl-8">

            <div class="report-card">

                <div class="report-card-header">

                    <div>

                        <h2 class="report-card-title">
                            Monthly Listings & Inquiries
                        </h2>

                        <div class="report-card-description">
                            Compare property supply with
                            customer demand.
                        </div>

                    </div>

                    <span class="report-badge">
                        2026
                    </span>

                </div>


                <div class="report-chart">

                    <canvas id="reportLine"></canvas>

                </div>

            </div>

        </div>


        <!-- =================================================
             PROPERTY CATEGORIES
        ================================================== -->

        <div class="col-xl-4">

            <div class="report-card">

                <div class="report-card-header">

                    <div>

                        <h2 class="report-card-title">
                            Property Categories
                        </h2>

                        <div class="report-card-description">
                            Distribution of property listings.
                        </div>

                    </div>

                </div>


                <div class="report-chart-small">

                    <canvas id="reportPie"></canvas>

                </div>

            </div>

        </div>


        <!-- =================================================
             LOCATION PERFORMANCE
        ================================================== -->

        <div class="col-12">

            <div class="report-card">

                <div class="report-card-header">

                    <div>

                        <h2 class="report-card-title">
                            Location Performance
                        </h2>

                        <div class="report-card-description">
                            Compare listing activity across
                            major locations.
                        </div>

                    </div>

                    <span class="report-badge">
                        Top Locations
                    </span>

                </div>


                <div class="report-chart">

                    <canvas id="locationChart"></canvas>

                </div>


                <!-- LOCATION TABLE -->

                <div class="location-table-wrapper">

                    <div class="location-table-title">
                        Location Summary
                    </div>


                    <div class="table-responsive">

                        <table class="table location-table">

                            <thead>

                                <tr>

                                    <th>
                                        Location
                                    </th>

                                    <th>
                                        Listings
                                    </th>

                                    <th>
                                        Performance
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                                <tr>

                                    <td>

                                        <span class="location-name">
                                            Ahmedabad
                                        </span>

                                    </td>

                                    <td>

                                        <span class="location-number">
                                            54
                                        </span>

                                    </td>

                                    <td>

                                        <div class="location-progress">

                                            <div class="location-progress-bar" style="width:100%;"></div>

                                        </div>

                                    </td>

                                </tr>


                                <tr>

                                    <td>

                                        <span class="location-name">
                                            Surat
                                        </span>

                                    </td>

                                    <td>

                                        <span class="location-number">
                                            39
                                        </span>

                                    </td>

                                    <td>

                                        <div class="location-progress">

                                            <div class="location-progress-bar" style="width:72%;"></div>

                                        </div>

                                    </td>

                                </tr>


                                <tr>

                                    <td>

                                        <span class="location-name">
                                            Vadodara
                                        </span>

                                    </td>

                                    <td>

                                        <span class="location-number">
                                            27
                                        </span>

                                    </td>

                                    <td>

                                        <div class="location-progress">

                                            <div class="location-progress-bar" style="width:50%;"></div>

                                        </div>

                                    </td>

                                </tr>


                                <tr>

                                    <td>

                                        <span class="location-name">
                                            Rajkot
                                        </span>

                                    </td>

                                    <td>

                                        <span class="location-number">
                                            19
                                        </span>

                                    </td>

                                    <td>

                                        <div class="location-progress">

                                            <div class="location-progress-bar" style="width:35%;"></div>

                                        </div>

                                    </td>

                                </tr>


                                <tr>

                                    <td>

                                        <span class="location-name">
                                            Gandhinagar
                                        </span>

                                    </td>

                                    <td>

                                        <span class="location-number">
                                            15
                                        </span>

                                    </td>

                                    <td>

                                        <div class="location-progress">

                                            <div class="location-progress-bar" style="width:28%;"></div>

                                        </div>

                                    </td>

                                </tr>


                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>


        <!-- =================================================
             INSIGHTS
        ================================================== -->

        <div class="col-md-4">

            <div class="insight-box">

                <div class="insight-icon">

                    <i class="bi bi-trophy"></i>

                </div>

                <div class="insight-title">
                    Top Location
                </div>

                <p class="insight-text">

                    Ahmedabad currently has the highest
                    number of property listings.

                </p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="insight-box">

                <div class="insight-icon">

                    <i class="bi bi-house-check"></i>

                </div>

                <div class="insight-title">
                    Popular Property
                </div>

                <p class="insight-text">

                    Apartments represent the largest
                    category of available properties.

                </p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="insight-box">

                <div class="insight-icon">

                    <i class="bi bi-activity"></i>

                </div>

                <div class="insight-title">
                    Demand Trend
                </div>

                <p class="insight-text">

                    Customer inquiries are currently
                    growing faster than new listings.

                </p>

            </div>

        </div>

    </div>

</div>


<script>
    /* =========================================================
       REPORT CHARTS
    ========================================================= */

    document.addEventListener(
        "DOMContentLoaded",
        function () {


            /* =================================================
               CHECK CHART.JS
            ================================================= */

            if (typeof Chart === "undefined") {

                console.error(
                    "Chart.js was not loaded."
                );

                return;

            }


            /* =================================================
               CHART DEFAULTS
            ================================================= */

            Chart.defaults.font.family =
                "DM Sans, Arial, sans-serif";

            Chart.defaults.font.size = 12;

            Chart.defaults.color =
                "#748094";


            /* =================================================
               MONTHLY LISTINGS + INQUIRIES
            ================================================= */

            const lineElement =
                document.getElementById(
                    "reportLine"
                );


            if (lineElement) {

                new Chart(
                    lineElement, {

                    type: "line",

                    data: {

                        labels: [
                            "Jan",
                            "Feb",
                            "Mar",
                            "Apr",
                            "May",
                            "Jun",
                            "Jul",
                            "Aug"
                        ],

                        datasets: [

                            {

                                label: "Listings",

                                data: [
                                    8,
                                    14,
                                    12,
                                    20,
                                    18,
                                    26,
                                    31,
                                    35
                                ],

                                borderWidth: 3,

                                tension: .4,

                                fill: false,

                                pointRadius: 4,

                                pointHoverRadius: 7

                            },


                            {

                                label: "Inquiries",

                                data: [
                                    15,
                                    18,
                                    24,
                                    29,
                                    25,
                                    37,
                                    42,
                                    48
                                ],

                                borderWidth: 3,

                                tension: .4,

                                fill: false,

                                pointRadius: 4,

                                pointHoverRadius: 7

                            }

                        ]

                    },


                    options: {

                        responsive: true,

                        maintainAspectRatio: false,


                        interaction: {

                            intersect: false,

                            mode: "index"

                        },


                        plugins: {

                            legend: {

                                position: "top",

                                align: "end",

                                labels: {

                                    usePointStyle: true,

                                    boxWidth: 8,

                                    padding: 18

                                }

                            },


                            tooltip: {

                                backgroundColor: "#0b2239",

                                titleColor: "#ffffff",

                                bodyColor: "#d9e2ea",

                                padding: 12,

                                cornerRadius: 10

                            }

                        },


                        scales: {

                            x: {

                                grid: {

                                    display: false

                                }

                            },


                            y: {

                                beginAtZero: true,

                                ticks: {

                                    precision: 0

                                },

                                grid: {

                                    color: "#edf1f5"

                                }

                            }

                        }

                    }

                }

                );

            }


            /* =================================================
               PROPERTY CATEGORY
            ================================================= */

            const pieElement =
                document.getElementById(
                    "reportPie"
                );


            if (pieElement) {

                new Chart(
                    pieElement, {

                    type: "doughnut",

                    data: {

                        labels: [

                            "Apartment",

                            "Villa",

                            "House",

                            "Office",

                            "Land"

                        ],


                        datasets: [

                            {

                                data: [

                                    38,

                                    24,

                                    18,

                                    12,

                                    8

                                ],

                                borderWidth: 3,

                                hoverOffset: 8

                            }

                        ]

                    },


                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        cutout: "62%",


                        plugins: {

                            legend: {

                                position: "bottom",

                                labels: {

                                    usePointStyle: true,

                                    padding: 16,

                                    boxWidth: 8

                                }

                            },


                            tooltip: {

                                backgroundColor: "#0b2239",

                                padding: 12,

                                cornerRadius: 10

                            }

                        }

                    }

                }

                );

            }


            /* =================================================
               LOCATION CHART
            ================================================= */

            const locationElement =
                document.getElementById(
                    "locationChart"
                );


            if (locationElement) {

                new Chart(
                    locationElement, {

                    type: "bar",

                    data: {

                        labels: [

                            "Ahmedabad",

                            "Surat",

                            "Vadodara",

                            "Rajkot",

                            "Gandhinagar"

                        ],


                        datasets: [

                            {

                                label: "Listings",

                                data: [

                                    54,

                                    39,

                                    27,

                                    19,

                                    15

                                ],

                                borderRadius: 8,

                                borderSkipped: false

                            }

                        ]

                    },


                    options: {

                        indexAxis: "y",

                        responsive: true,

                        maintainAspectRatio: false,


                        plugins: {

                            legend: {

                                display: false

                            },


                            tooltip: {

                                backgroundColor: "#0b2239",

                                padding: 12,

                                cornerRadius: 10

                            }

                        },


                        scales: {

                            x: {

                                beginAtZero: true,

                                ticks: {

                                    precision: 0

                                },

                                grid: {

                                    color: "#edf1f5"

                                }

                            },


                            y: {

                                grid: {

                                    display: false

                                }

                            }

                        }

                    }

                }

                );

            }

        }

    );
</script>


<?php

require_once __DIR__ . "/footer.php";

?>