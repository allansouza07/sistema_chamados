# Prompts utilizados / modelo de registro

Este documento registra os prompts de referência previstos na atividade e uma síntese dos usos realizados na preparação do MVP. Ajuste-o para refletir exatamente as interações efetivamente realizadas durante seu desenvolvimento.

## Planejamento
“Analise os requisitos da atividade fornecida. Tenho 120 minutos para desenvolver a aplicação usando PHP e MySQL. Organize um backlog técnico priorizado, identifique as dependências entre as funcionalidades, proponha uma arquitetura simples e defina critérios de aceitação. Ainda não escreva código. Apresente as decisões técnicas e suas justificativas.”

## Modelagem
“Com base nos requisitos e no planejamento aprovado, proponha a modelagem relacional do banco de dados MySQL. Justifique os tipos de dados, chaves e restrições. Gere o script SQL de criação das tabelas e um script seguro de inicialização contendo um administrador, dois funcionários e chamados de exemplo. Utilize apenas dados fictícios.”

## Implementação incremental
“Implemente a próxima funcionalidade do backlog aprovado. Respeite os requisitos de segurança e a arquitetura definida. Não modifique funcionalidades já validadas sem necessidade. Ao concluir, explique quais arquivos foram criados ou alterados, quais decisões foram tomadas e como posso testar manualmente a funcionalidade antes de avançar.”

## Auditoria
“Atue como um auditor de segurança de aplicações web. Analise exclusivamente o código deste projeto local. Verifique autenticação, autorização, SQL Injection, XSS, CSRF, IDOR, gerenciamento de sessões e escalonamento de privilégios. Não presuma que a aplicação está segura. Identifique falhas concretas, indique os arquivos afetados, classifique a gravidade e proponha testes locais para verificar cada problema. Não altere o código até que eu aprove as correções.”

## Síntese de uso
A IA foi usada para estruturar requisitos, propor o modelo relacional, gerar uma arquitetura PHP/PDO simples, implementar regras de autenticação/autorização e preparar documentação e casos de teste. O estudante deve revisar o código, executar os testes e ser capaz de justificar as decisões.
