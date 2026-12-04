<?php
/**
 * Arquivo: includes/secoes/seguranca.php
 * Descrição: Seção âncora #seguranca da página inicial. Nesta Etapa 1 contém
 *            estrutura provisória para receber na Etapa 5 os conteúdos 3.8
 *            (Proteção de senhas) e 4.1 a 4.3 (Tríade CID, riscos da empresa
 *            SecureWeb Solutions, boas práticas e ética profissional).
 * Usado por: index.php (via require)
 * Data: 2026-12-03
 */
?>
<!-- ===== SEÇÃO: Segurança (âncora #seguranca — conteúdo provisório Etapa 1) ===== -->
<section id="seguranca" class="secao-padrao secao-superficie" aria-labelledby="titulo-seguranca">
    <div class="container-cripto d-flex flex-column gap-4">
        <!-- Cabeçalho da seção -->
        <div class="d-flex flex-column gap-2" style="max-width: 42rem;">
            <span class="selo-etapa texto-label-sm">Etapa 1 · Estrutura provisória</span>
            <h2 id="titulo-seguranca" class="texto-headline-lg mb-0">
                Criptografia e segurança no desenvolvimento web
            </h2>
            <p class="texto-body-md texto-variante mb-0">
                Espaço reservado para proteção de senhas, tríade CID (Confidencialidade, Integridade e Disponibilidade), riscos para a SecureWeb Solutions, boas práticas e ética profissional.
            </p>
        </div>

        <!-- Cartões provisórios correspondentes aos subitens da seção 6.3 -->
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">verified_user</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">4.1 Tríade CID</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Receberá na Etapa 5 a relação entre criptografia, hash, confidencialidade, integridade e disponibilidade.
                    </p>
                </article>
            </div>
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">warning</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">4.2 Riscos para empresas</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Receberá na Etapa 5 os impactos do armazenamento inadequado de senhas para a SecureWeb Solutions.
                    </p>
                </article>
            </div>
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">checklist</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">3.8 e 4.3 Boas práticas e ética</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Receberá na Etapa 5 as orientações para iniciantes, uso de dados fictícios e proteção com salt.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>
<!-- fim: Segurança -->
