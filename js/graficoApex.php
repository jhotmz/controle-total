<script>
document.addEventListener("DOMContentLoaded", function () {

// VARIAVEIS DO PHP
let catDesp = <?= json_encode($catDesp) ?>;
let valDesp = <?= json_encode($valDesp) ?>;

let catEnt = <?= json_encode($catEnt) ?>;
let valEnt = <?= json_encode($valEnt) ?>;

// garante que são números
valDesp = valDesp.map(Number);
valEnt  = valEnt.map(Number);

//Se não existir gráfico, não exibir HTML
if (valEnt.length === 0) {
    document.getElementById("receitasTitle").style.display = "none";
    document.getElementById("graficoEntradas").style.display = "none";
}

if (valDesp.length === 0) {
    document.getElementById("despesasTitle").style.display = "none";
    document.getElementById("graficoDespesas").style.display = "none";
}


//Esconder gráfico caso não exista
if (valDesp.length === 0 && valEnt.length === 0){
     document.querySelector(".graficos").innerHTML = "";
      return; 
    }

// ---------- DESPESAS ----------
var optionsDesp = {
    chart: {
        type: 'donut',
        height: 350
    },
    series: valDesp,
    labels: catDesp,

    plotOptions: {  
        pie: {
            donut: {
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total',
                           formatter: function(w) {
                                    let soma = w.globals.seriesTotals.reduce((a, b) => a + b, 0);

                                    return soma.toLocaleString('pt-BR', {
                                        style: 'currency',
                                        currency: 'BRL'
                                    });
                                }
                    }
                }
            }
        }
    },

    dataLabels: {
        enabled: true,
        formatter: function (val) {
            return val.toFixed(1) + "%";
        }
    },

    legend: {
        position: 'bottom'
    },

    tooltip: {
        y: {
            formatter: function (value) {
                return "R$ " + value.toFixed(2);
            }
        }
    },

    colors: ['#ff4d4d','#ff944d','#ffd24d', '#F5B027', '#F08080']
};

new ApexCharts(document.querySelector("#graficoDespesas"), optionsDesp).render();


// ---------- ENTRADAS ----------
var optionsEnt = {
    chart: {
        type: 'donut',
        height: 350
    },
    series: valEnt,
    labels: catEnt,

    plotOptions: {  
        pie: {
            donut: {
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total',
                        formatter: function(w) {
                                    let soma = w.globals.seriesTotals.reduce((a, b) => a + b, 0);

                                    return soma.toLocaleString('pt-BR', {
                                        style: 'currency',
                                        currency: 'BRL'
                                    });
                                }
                    }
                }
            }
        }
    },

    dataLabels: {
        enabled: true,
        formatter: function (val) {
            return val.toFixed(1) + "%";
        }
    },

    legend: {
        position: 'bottom'
    },

    tooltip: {
        y: {
            formatter: function (value) {
                return "R$ " + value.toFixed(2);
            }
        }
    },

    colors: ['#4dff88','#33cc66','#2eb82e']
};

new ApexCharts(document.querySelector("#graficoEntradas"), optionsEnt).render();

});
</script>
