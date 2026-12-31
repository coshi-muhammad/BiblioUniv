Chart.defaults.color = getComputedStyle(document.body).color;
const $canvas = $("#loans-chart");
const chartData = $canvas.data("chart");

new Chart($canvas, {
  type: "bar",
  data: {
    labels: chartData.labels,
    datasets: [{ label: "Loans", data: chartData.values, backgroundColor: "#c79a3b" }]
  },
  options: {
    maintainAspectRatio: false,
    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
  }
});
