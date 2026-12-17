select p.codhab, h.nomhab, h.perhab, count(*) as qtd from HABILPROGGR p
	JOIN HABILITACAOGR h on p.codhab = h.codhab and p.codcur = h.codcur
	where 
	dtafim >='__dtaini__-01-01'
	AND dtafim <= '__dtafim__-12-31'
    AND tipenchab like 'Conclus%o'
	AND 
	p.codcur IN (__curso__)
	GROUP BY p.codcur, p.codhab, h.nomhab, h.perhab
