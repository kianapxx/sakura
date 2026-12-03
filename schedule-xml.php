<?php require __DIR__.'/config.php';page_header('Расписание XML / XSLT');$xml=__DIR__.'/data/schedule.xml';?>
<main><section class="inner-page"><h1>Расписание: XML → XSLT → HTML</h1><div class="demo-panel"><p>Пример XML-записи о занятости мастера, преобразование XSLT и результат в браузере. Для просмотра преобразования откройте XML-файл: браузер применит подключённую таблицу стилей XSLT.</p><p><a class="demo-btn" href="data/schedule.xml" target="_blank" rel="noopener">Открыть результат XML + XSLT</a> <a href="data/schedule.xsl" target="_blank" rel="noopener">Открыть XSLT</a></p><h3>Фрагмент XML</h3><pre><code>&lt;appointment date="2026-12-02"&gt;
  &lt;time&gt;10:00&lt;/time&gt;
  &lt;master&gt;Марина&lt;/master&gt;
  &lt;service&gt;Маникюр с покрытием&lt;/service&gt;
  &lt;status&gt;Подтверждена&lt;/status&gt;
&lt;/appointment&gt;</code></pre><h3>Правило XSLT</h3><pre><code>&lt;xsl:template match="appointment"&gt;
  &lt;tr&gt;
    &lt;td&gt;&lt;xsl:value-of select="@date"/&gt;&lt;/td&gt;
    &lt;td&gt;&lt;xsl:value-of select="time"/&gt;&lt;/td&gt;
    &lt;td&gt;&lt;xsl:value-of select="master"/&gt;&lt;/td&gt;
    &lt;td&gt;&lt;xsl:value-of select="service"/&gt;&lt;/td&gt;
    &lt;td&gt;&lt;xsl:value-of select="status"/&gt;&lt;/td&gt;
  &lt;/tr&gt;
&lt;/xsl:template&gt;</code></pre></div></section></main><?php page_footer();?>