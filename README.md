# Satelia Technical Test

## How to install

This project use Docker and a Makefile.

Clone the project into your working directory with Git, then write the following command :
 - make init 

When the command finishes with success, you can see the project in your favorite browser at :
 - http://satelia.localhost:9991


## Key things to know
- It uses Symfony 8.1 with PHP 8.5
- Right now, the docker-compose is only suitable for **dev environment only**
- In production, the sqlite database has to be created in the var/db directory. When deploying the project, don't forget to put the content of the directory outside this project and symlink it.