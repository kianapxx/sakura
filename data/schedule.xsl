<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output method="html" encoding="UTF-8"/>

    <xsl:template match="/schedule">
        <html lang="ru">
            <head>
                <meta charset="UTF-8"/>
                <title>Расписание SAKURA</title>
                <style>
                    body{font:16px Arial,sans-serif;background:#fff7fc;color:#8f285b;padding:30px}
                    table{border-collapse:collapse;width:100%;background:white}
                    th,td{padding:12px;border:1px solid #efc9dc;text-align:left}
                    th{background:#f9d9eb}
                    h1{font-weight:400}
                </style>
            </head>
            <body>
                <h1>Расписание салона SAKURA</h1>
                <table>
                    <tr>
                        <th>Дата</th>
                        <th>Время</th>
                        <th>Мастер</th>
                        <th>Услуга</th>
                        <th>Статус</th>
                    </tr>
                    <xsl:for-each select="appointment">
                        <tr>
                            <td><xsl:value-of select="@date"/></td>
                            <td><xsl:value-of select="time"/></td>
                            <td><xsl:value-of select="master"/></td>
                            <td><xsl:value-of select="service"/></td>
                            <td><xsl:value-of select="status"/></td>
                        </tr>
                    </xsl:for-each>
                </table>
            </body>
        </html>
    </xsl:template>
</xsl:stylesheet>
