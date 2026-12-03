-- Idempotent: prestamos_semana display name = loan amount (USD), not N credits.
UPDATE metas SET nombre='Monto prestado por semana'
WHERE tipo='prestamos_semana'
  AND nombre IN ('Prestamos creados por semana','Prestamos / semana');
