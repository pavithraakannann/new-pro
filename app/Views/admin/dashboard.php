<?= $this->extend('layout/admin/main') ?>
<style>
    #month-filter {
        background: #000 !important;
    color: white !important;
    }
    #year-filter {
        background: #000 !important;
    color: white !important;
    }
</style>
<?= $this->section('content') ?>


<div class="flex flex-col gap-7">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-7">
        <div class="bg-lightblue-100 rounded-2xl p-6">
            <p class="text-sm font-semibold text-black mb-2">Total Profiles</p>
            <div class="flex items-center justify-between">
                <h2 class="text-2xl leading-9 font-semibold text-black"><?= $total ?></h2>

            </div>
        </div>
        <div class="bg-lightpurple-100 rounded-2xl p-6">
            <p class="text-sm font-semibold text-black mb-2">Accepted Profiles</p>
            <div class="flex items-center justify-between">
                <h2 class="text-2xl leading-9 font-semibold text-black"><?= $Accepted ?></h2>
                <div class="flex items-center gap-1">
                    <p class="text-xs leading-[18px] text-black"></p>
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.45488 5.60777L14 4L12.6198 9.6061L10.898 7.9532L8.12069 10.8463C8.02641 10.9445 7.89615 11 7.76 11C7.62385 11 7.49359 10.9445 7.39931 10.8463L5.36 8.72199L2.36069 11.8463C2.16946 12.0455 1.85294 12.0519 1.65373 11.8607C1.45453 11.6695 1.44807 11.3529 1.63931 11.1537L4.99931 7.65373C5.09359 7.55552 5.22385 7.5 5.36 7.5C5.49615 7.5 5.62641 7.55552 5.72069 7.65373L7.76 9.77801L10.1766 7.26067L8.45488 5.60777Z" fill="#1C1C1C" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-lightblue-100 rounded-2xl p-6">
            <p class="text-sm font-semibold text-black mb-2">Pending  Profiles</p>
            <div class="flex items-center justify-between">
                <h2 class="text-2xl leading-9 font-semibold text-black"><?= $Pending ?></h2>
                <div class="flex items-center gap-1">
                    <p class="text-xs leading-[18px] text-black"></p>
                    <svg width="16" height="16" class="rotate-180" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.45488 5.60777L14 4L12.6198 9.6061L10.898 7.9532L8.12069 10.8463C8.02641 10.9445 7.89615 11 7.76 11C7.62385 11 7.49359 10.9445 7.39931 10.8463L5.36 8.72199L2.36069 11.8463C2.16946 12.0455 1.85294 12.0519 1.65373 11.8607C1.45453 11.6695 1.44807 11.3529 1.63931 11.1537L4.99931 7.65373C5.09359 7.55552 5.22385 7.5 5.36 7.5C5.49615 7.5 5.62641 7.55552 5.72069 7.65373L7.76 9.77801L10.1766 7.26067L8.45488 5.60777Z" fill="#1C1C1C" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-7">

        <!-- <div class="bg-lightwhite dark:bg-white/5 p-6 rounded-2xl">
            <div class="flex gap-3">
                <h2 class="text-sm font-semibold text-black dark:text-white mb-4 flex-1">Directory By Category </h2>

                <div>
                    <button class="btn py-1 px-3 text-[11.5px]" id="general-branch-wise-reload">&#8635;</button>
                </div>
            </div>
            <div id="general-branch-wise"></div>
        </div> -->
      <div class="lg:col-span-3 bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-sm font-semibold text-black dark:text-white">New Profiles by Month</h2>
        <button class="btn py-1 px-3 text-[11.5px]" id="publish-month-reload">&#8635;</button>
    </div>
    <div id="publish-month"></div>
</div>

    </div>

</div>



<?= $this->endSection() ?>
<?= $this->section('footer') ?>

<script src="<?= base_url('admin/assets/js/apexcharts.js') ?>"></script>
<script src="<?= base_url('admin/assets/js/apexcharts-project.js') ?>"></script>

<!--<script>-->
<!--    const chartConfig = {-->
<!--        bar: {-->
<!--            chart: {-->
<!--                height: 236,-->
<!--                type: "bar",-->
<!--                events: {-->
<!--                    click: function(chart, w, e) {},-->
<!--                },-->
<!--                toolbar: {-->
<!--                    show: false,-->
<!--                },-->
<!--            },-->
<!--            colors: ["#A8C5DA"],-->
<!--            plotOptions: {-->
<!--                bar: {-->
<!--                    columnWidth: "30%",-->
<!--                    distributed: true,-->
<!--                },-->
<!--            },-->
<!--            dataLabels: {-->
<!--                enabled: false,-->
<!--            },-->
<!--            legend: {-->
<!--                show: false,-->
<!--            },-->
<!--            yaxis: {-->
<!--                tickAmount: 5,-->
<!--                labels: {-->
<!--                    offsetX: -10,-->
<!--                    offsetY: 0,-->
<!--                    style: {-->
<!--                        fontSize: "12px",-->
<!--                    },-->
<!--                },-->
<!--                opposite: false,-->
<!--            },-->
<!--            series: [{-->
<!--                name: "This Year",-->
<!--                data: [],-->
<!--            }, ],-->
<!--            xaxis: {-->
<!--                categories: [],-->
<!--                labels: {-->
<!--                    style: {-->
<!--                        fontSize: "12px",-->
<!--                        color: "rgb(55, 61, 63)",-->
<!--                    },-->
<!--                },-->
<!--            },-->
<!--            noData: {-->
<!--                text: 'Loading...'-->
<!--            }-->
<!--        },-->
<!--        donut: {-->
<!--            series: [],-->
<!--            chart: {-->
<!--                type: "donut",-->
<!--                height: 320,-->
<!--                fontFamily: "Nunito, sans-serif",-->
<!--            },-->
<!--            dataLabels: {-->
<!--                enabled: false,-->
<!--            },-->
<!--            legend: {-->
<!--                position: "bottom",-->
<!--                horizontalAlign: "center",-->
<!--                fontSize: "12px",-->
<!--                markers: {-->
<!--                    width: 6,-->
<!--                    height: 6,-->
<!--                    offsetX: -5,-->
<!--                },-->

<!--                offsetY: 16,-->
<!--            },-->
<!--            plotOptions: {-->
<!--                pie: {-->
<!--                    donut: {-->
<!--                        size: "65%",-->
<!--                        background: "transparent",-->
<!--                        labels: {-->
<!--                            show: true,-->
<!--                            name: {-->
<!--                                show: true,-->
<!--                                fontSize: "16px",-->
<!--                                offsetY: 0,-->
<!--                                color: "#1c1c1c",-->
<!--                            },-->
<!--                            value: {-->
<!--                                show: true,-->
<!--                                fontSize: "14px",-->
<!--                                color: "#1c1c1c",-->
<!--                                offsetY: 5,-->
<!--                                formatter: (val) => {-->
<!--                                    return val;-->
<!--                                },-->
<!--                            },-->
<!--                            total: {-->
<!--                                show: true,-->
<!--                                label: "Total",-->
<!--                                color: "#1c1c1c",-->
<!--                                fontSize: "16px",-->
<!--                                formatter: (val) => {-->
<!--                                    return val.globals.seriesTotals.reduce((a, b) => {-->
<!--                                        return a + b-->
<!--                                    }, 0)-->
<!--                                },-->
<!--                            },-->
<!--                        },-->
<!--                    },-->
<!--                },-->
<!--            },-->
<!--            colors: ['#59A8D4', "#1C1C1C", "#BAEDBD", "#C6C7F8", '#FFC555'],-->
<!--            labels: [],-->
<!--            states: {-->

<!--                hover: {-->
<!--                    filter: {-->
<!--                        type: "none",-->
<!--                        value: 0.15,-->
<!--                    },-->
<!--                },-->
<!--                active: {-->
<!--                    filter: {-->
<!--                        type: "none",-->
<!--                        value: 0.15,-->
<!--                    },-->
<!--                },-->
<!--            },-->
<!--        }-->
<!--    }-->

<!--    const ProChart = {-->
<!--        charts: new Map(),-->
<!--        __init: function(containerId, {-->
<!--            chartType,-->
<!--            url,-->
<!--            payload,-->
<!--            reloadButtonId-->
<!--        }) {-->
<!--            const uuid = crypto.randomUUID();-->
<!--            let config = null;-->
<!--            switch (chartType) {-->
<!--                case 'bar':-->
<!--                    config = chartConfig.bar-->
<!--                    break;-->
<!--                case 'donut':-->
<!--                    config = chartConfig.donut-->
<!--                    break;-->

<!--                default:-->
<!--                    config = chartConfig.bar-->
<!--                    break;-->
<!--            }-->
<!--            const chart = new ApexCharts(document.querySelector(containerId), config);-->
<!--            chart.render();-->
<!--            this.charts.set(uuid, {-->
<!--                chartType,-->
<!--                chart,-->
<!--                url,-->
<!--                payload,-->
<!--            });-->
<!--            this.populate(uuid)-->


<!--            $(containerId).parent().find('select').data('uuid', uuid).change(this.reload)-->
<!--            $(reloadButtonId).data('uuid', uuid).click(this.reload)-->

<!--        },-->
<!--        populate: async function(uuid) {-->

<!--            try {-->
<!--                if (!this.charts.has(uuid)) return;-->

<!--                const data = this.charts.get(uuid)-->
<!--                const payload = data.payload-->
<!--                const formdata = new FormData();-->
<!--                console.log(payload);-->
<!--                for (const key in payload) {-->
<!--                    formdata.append(key, payload[key].val());-->
<!--                }-->
<!--                const url = data.url;-->
<!--                const options = {-->
<!--                    method: 'POST',-->
<!--                    mode: 'cors',-->
<!--                    cache: 'no-cache',-->
<!--                    credentials: 'same-origin',-->
<!--                    body: formdata,-->
<!--                }-->
<!--                const rawdata = await fetch(url, options);-->
<!--                const res = await rawdata.json();-->

<!--                if (res.status === "success") {-->

<!--                    if (data.chartType == "donut") {-->
<!--                        console.log(uuid)-->

<!--                        console.log(data.chart)-->
<!--                        await data.chart.updateSeries(res.data.series);-->
<!--                        data.chart.updateOptions({-->
<!--                            labels: res.data.labels-->
<!--                        })-->

<!--                    } else {-->
<!--                        data.chart.updateSeries([{-->
<!--                            data: res.data-->
<!--                        }])-->
<!--                    }-->

<!--                    return;-->
<!--                }-->
<!--            } catch (e) {-->
<!--                console.error(e)-->
<!--            }-->
<!--        },-->
<!--        reload: function(e) {-->
<!--            ProChart.populate($(this).data('uuid'))-->
<!--        }-->
<!--    }-->
<!--    ProChart.__init('#general-branch-wise', {-->
<!--        chartType: 'donut',-->
<!--        reloadButtonId: "#general-branch-wise-reload",-->
<!--        url: '<?= base_url('api/admin/dashboard/news/category-wise') ?>',-->
<!--        payload: {-->

<!--        },-->
<!--    })-->
<!--    ProChart.__init('#publish-month', {-->
<!--        chartType: 'bar',-->
<!--        reloadButtonId: "#publish-month-reload",-->
<!--        url: '<?= base_url('api/admin/dashboard/news/publish-month-wise') ?>',-->
<!--        payload: {-->

<!--        },-->
<!--    })-->
<!--    ProChart.__init('#news-analytics-category', {-->
<!--        chartType: 'bar',-->
<!--        reloadButtonId: "#news-analytics-category-reload",-->
<!--        url: '<?= base_url('api/admin/dashboard/news/news-analytics-by-category') ?>',-->
<!--        payload: {-->

<!--        },-->
<!--    })-->
<!--</script>-->

<script>
    const chartConfig = {
        bar: {
            chart: {
                height: 230,
                type: "bar",
                toolbar: {
                    show: false
                },
                animations: {
                    enabled: true,
                    easing: "easeinout",
                    speed: 800
                }
            },
            colors: ["#de3230", "#28a745", "#ffc107", "#dc3545"],
            plotOptions: {
                bar: {
                    columnWidth: "13%",
                    distributed: true
                }
            },
            dataLabels: {
                enabled: true,
                formatter: val => val.toLocaleString(),
                style: {
                    fontSize: "12px",
                    colors: ["#333"]
                }
            },
            legend: {
                show: false
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: val => val.toLocaleString()
                }
            },
            yaxis: {
                tickAmount: 5,
                labels: {
                    offsetX: -10,
                    style: {
                        fontSize: "12px"
                    }
                }
            },
            series: [{
                name: "Monthly profiles",
                data: []
            }],
            xaxis: {
                categories: [],
                labels: {
                    style: {
                        fontSize: "12px",
                        color: "rgb(55, 61, 63)"
                    }
                }
            },
            noData: {
                text: "Loading..."
            }
        }
    };

    const ProChart = {
        chart: null,
        url: "<?= base_url('admin/profiles/monthly') ?>",
        init() {
            this.chart = new ApexCharts(document.querySelector("#publish-month"), chartConfig.bar);
            this.chart.render();
            this.populate();

            document.getElementById("publish-month-reload").addEventListener("click", () => this.populate());
        },
        async populate() {
            const month = (new Date().getMonth() + 1).toString().padStart(2, "0");
            const year = new Date().getFullYear().toString();

            const formData = new FormData();
            formData.append("month", month);
            formData.append("year", year);

            try {
                const response = await fetch(this.url, {
                    method: "POST",
                    body: formData
                });
                const res = await response.json();

                if (res.status === "success" && res.data.length > 0) {
                    this.chart.updateSeries([{
                        data: res.data
                    }]);
                    this.chart.updateOptions({
                        xaxis: {
                            categories: res.categories
                        }
                    });
                } else {
                    this.chart.updateOptions({
                        series: [{
                            data: []
                        }],
                        noData: {
                            text: "No profiles in this month"
                        }
                    });
                }
            } catch (error) {
                console.error("Chart Data Fetch Error:", error);
            }
        }
    };

    document.addEventListener("DOMContentLoaded", () => {
        ProChart.init();
    });
</script>



<?= $this->endSection() ?>