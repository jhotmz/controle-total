        // Função principal que busca as despesas
        async function buscarDespesas() {
            console.log("1. Função buscarDespesas() começou");

            const dia_inicio = document.getElementById('dia_inicio')?.value || '';
            const dia_fim = document.getElementById('dia_fim')?.value || '';
            const mes = document.getElementById('mes')?.value || '';
            const ano = document.getElementById('ano')?.value || '';

            console.log("2. Valores capturados:", {
                dia_inicio,
                dia_fim,
                mes,
                ano
            });

            if (!mes || !ano) {
                alert("Selecione mês e ano");
                return;
            }

            const dados = {
                dia_inicio,
                dia_fim,
                mes,
                ano
            };
            console.log("3. Dados que serão enviados:", dados);

            const tbody = document.getElementById('tbody');
            const tabela = document.getElementById('tabela');

            if (!tbody || !tabela) {
                console.error("4. ERRO: elementos #tbody ou #tabela não encontrados no HTML");
                return;
            }

            tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;">Carregando...</td></tr>';
            tabela.style.display = 'table';

            try {
                console.log("5. Iniciando fetch para buscar_despesas.php");

                const resposta = await fetch('../php/api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(dados)
                });

                console.log("6. Resposta recebida. Status:", resposta.status);

                if (!resposta.ok) {
                    throw new Error(`Erro HTTP: ${resposta.status}`);
                }

                const resultado = await resposta.json();
                console.log("7. JSON recebido:", resultado);

                if (!resultado.success) {
                    console.warn("8. Sucesso = false. Mensagem:", resultado.error);
                    tbody.innerHTML = `<tr><td colspan="3" style="color:red;">${resultado.error || 'Erro desconhecido'}</td></tr>`;
                    return;
                }

                console.log("9. Sucesso! Quantidade de despesas:", resultado.data?.length || 0);
                mostrarDespesas(resultado.data);

                document.getElementById('total').innerText =
            "Vencimentos: R$ " + (resultado.total);
                const saldo_atual = resultado.saldo;

const elSaldo = document.getElementById('saldoDia');
elSaldo.innerText = "Saldo: R$ " + saldo_atual.toFixed(2);


if (saldo_atual < 0) {
    elSaldo.style.color = 'red';
} else {
    elSaldo.style.color = 'green';
}
                

            } catch (erro) {
                console.error("10. Erro completo no fetch:", erro);
                tbody.innerHTML = `<tr><td colspan="3" style="color:red;">Falha na busca: ${erro.message}</td></tr>`;
            }
        }

        function mostrarDespesas(lista) {
            console.log("11. Entrou em mostrarDespesas. Lista:", lista);

            const tbody = document.getElementById('tbody');
            tbody.innerHTML = '';

            if (!lista || lista.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;">Nenhuma despesa encontrada</td></tr>';
                return;
            }

            lista.forEach(despesa => {
                const tr = document.createElement('tr');

                
                const dataFormatada = despesa.data_despesa.split('-').reverse().join('/');


                const valorFormatado = Number(despesa.valor).toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                }) || `R$ ${despesa.valor}`;

                tr.innerHTML = `
            <td>${despesa.descricao || '—'}</td>
            <td>${dataFormatada}</td>
            <td>${valorFormatado}</td>
        `;

                tbody.appendChild(tr);
            });

            console.log("12. Tabela preenchida com", lista.length, "linhas");
        }