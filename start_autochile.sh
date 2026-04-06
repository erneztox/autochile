#!/bin/bash

# start_autochile.sh
# Script para iniciar el proyecto en Arch Linux de forma rápida

# 1. Comprobar si el módulo mysqli está habilitado
if ! php -m | grep -q mysqli; then
    echo "⚠️  El módulo 'mysqli' de PHP no parece estar habilitado."
    echo "Pasos para Arch Linux:"
    echo "  1. Ejecuta: sudo sed -i 's/;extension=mysqli/extension=mysqli/' /etc/php/php.ini"
    echo "  2. O edita manualmente /etc/php/php.ini y descomenta 'extension=mysqli'"
    echo "--------------------------------------------------------"
fi

# 2. Iniciar el servidor embebido de PHP
echo "🚀 Iniciando AutoChile en http://localhost:8000"
echo "Presiona Ctrl+C para detener."
php -S localhost:8000
