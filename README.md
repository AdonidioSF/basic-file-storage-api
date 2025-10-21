# basic-file-storage-api

API básica de armazenamento de arquivos em PHP utilizando conceitos de POO.

Suporta salvar arquivos das seguintes formas:
 - Localmente
 - Amazon S3

## Requisitos

 - PHP >= 8.0
 - Composer
 
## Instalação

 - Clone o repositório;
 - Instale as dependências do projeto utilizando o Composer: `composer install`
 - Crie um arquivo com o nome `.env` no diretório raiz do projeto. 
 - Copie o conteúdo do arquivo `.env.example` para o arquivo criado.

## Utilização
 - **Localmente:** altere o valor da chave `FILE_STORAGE` para `local` no arquivo `.env`.
 - **Amazon S3:** altere o valor da chave `FILE_STORAGE` para `s3` no arquivo `.env`. Neste mesmo arquivo, insira suas credencias do Amazon S3 nas chaves `S3_KEY`, `S3_SECRET`, `S3_REGION` e `S3_BUCKET`.
 - Execute o seguinte comando no diretório raiz do projeto para salvar o arquivo no método desejado: `php index.php`