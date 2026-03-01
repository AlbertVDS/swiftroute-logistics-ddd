#!/bin/bash

# Check if both arguments are provided
if [ $# -lt 3 ]; then
    echo "Usage: ./mmsf.sh <Domain> <ModelName> <TableName>"
    echo "Example: ./mmsf.sh Fleet Vehicle vehicles"
    exit 1
fi

DOMAIN=$1
MODEL=$2
TABLE=$3

echo "🚀 Generating Domain components for $DOMAIN..."

# 1. Generate the Migration
echo "🗄️  Creating Migration for $MODEL"
ddev artisan make:migration create_${TABLE}_table

# 2. Generate the Model
echo "📦 Creating Model: $MODEL in $DOMAIN..."
ddev artisan make:model --domain="$DOMAIN" --name="$MODEL"

# 3. Generate the Seeder
echo "🌱 Creating Seeder: ${MODEL}Seeder"
ddev artisan make:seeder ${MODEL}Seeder

# 4. Generate the Factory
echo "🏭 Creating Factory: ${MODEL}Factory"
ddev artisan make:factory ${MODEL}Factory

# 5. Generate the Filament Resource
echo "🎨 Creating Filament Resource: ${MODEL}Resource"
ddev artisan make:filament-resource ${MODEL}

echo "✅ Done! Components created for the $DOMAIN domain."
