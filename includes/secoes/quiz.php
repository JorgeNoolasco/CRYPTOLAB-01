<?php
/*
 * Arquivo: includes/secoes/quiz.php
 * Função: monta as cinco perguntas com alternativas e feedback acessíveis.
 * Uso: incluído por index.php na seção Quiz; usa includes/perguntas.php.
 * Data: 2026-12-03.
 */

// Carrega enunciados e gabarito para manter conteúdo separado da apresentação.
require __DIR__ . '/../perguntas.php';
// Escapa o conteúdo antes de incluí-lo em atributos ou texto da página.
$escaparPergunta = static fn (string $texto): string => htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
?>
<!-- ===== SEÇÃO: quiz ===== -->
<!-- aria-labelledby dá à seção o nome do título visível. -->
<section class="secao-conteudo" id="quiz" aria-labelledby="titulo-quiz">
    <div class="site-container">
        <header class="cabecalho-secao">
            <p class="eyebrow">Confira o que aprendeu</p>
            <h2 class="titulo-secao" id="titulo-quiz">Quiz de criptografia</h2>
            <p class="texto-apoio">São cinco questões. Escolha uma alternativa e veja o motivo logo em seguida; ao responder todas, confira sua pontuação e o gabarito.</p>
        </header>

        <!-- role group mantém perguntas e pontuação relacionadas como uma atividade. -->
        <div class="quiz" data-quiz>
            <?php foreach ($perguntasCripto as $indicePergunta => $itemPergunta): ?>
                <fieldset class="quiz-pergunta" data-pergunta data-correta="<?= (int) $itemPergunta['correta'] ?>">
                    <legend><span class="quiz-numero">Questão <?= $indicePergunta + 1 ?> de <?= count($perguntasCripto) ?></span><?= $escaparPergunta($itemPergunta['pergunta']) ?></legend>
                    <div class="quiz-alternativas">
                        <?php foreach ($itemPergunta['alternativas'] as $indiceAlternativa => $alternativa): ?>
                            <?php $idAlternativa = 'questao-' . ($indicePergunta + 1) . '-alternativa-' . ($indiceAlternativa + 1); ?>
                            <div class="quiz-opcao">
                                <!-- name agrupa as escolhas de cada pergunta para que apenas uma seja selecionada. -->
                                <!-- aria-describedby liga a escolha ao feedback anunciado depois do clique. -->
                                <input type="radio" id="<?= $escaparPergunta($idAlternativa) ?>" name="questao-<?= $indicePergunta + 1 ?>" value="<?= $indiceAlternativa ?>" aria-describedby="feedback-<?= $indicePergunta + 1 ?>">
                                <label for="<?= $escaparPergunta($idAlternativa) ?>"><?= $escaparPergunta($alternativa) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- role status anuncia certo/errado sem deslocar o foco. -->
                    <p class="quiz-feedback" id="feedback-<?= $indicePergunta + 1 ?>" role="status" aria-live="polite" data-feedback></p>
                    <p class="quiz-explicacao" data-explicacao hidden><?= $escaparPergunta($itemPergunta['explicacao']) ?></p>
                </fieldset>
            <?php endforeach; ?>

            <!-- aria-live anuncia pontuação e conclusão após cada resposta. -->
            <p class="quiz-pontuacao" data-pontuacao aria-live="polite">Respondidas: 0 de <?= count($perguntasCripto) ?>.</p>
            <section class="quiz-gabarito" data-gabarito hidden aria-labelledby="titulo-gabarito">
                <h3 class="h4" id="titulo-gabarito">Gabarito comentado</h3>
                <p data-resultado-final aria-live="polite"></p>
                <ol>
                    <?php foreach ($perguntasCripto as $indicePergunta => $itemPergunta): ?>
                        <li><strong>Questão <?= $indicePergunta + 1 ?>:</strong> <?= $escaparPergunta($itemPergunta['alternativas'][$itemPergunta['correta']]) ?>. <?= $escaparPergunta($itemPergunta['explicacao']) ?></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        </div>
    </div>
</section>
<!-- fim: quiz -->
