#!/bin/bash
echo "🔄 Sincronizando componentes desde la librería..."

LIB_DIR="/media/cangrejo2001/GitHub/componentes_login/src"
TARGET_DIR="resources/js"

mkdir -p "$TARGET_DIR/components"

# Copiar componentes
cp "$LIB_DIR/components/DarkLoginForm/DarkLoginForm.vue" "$TARGET_DIR/components/"
cp "$LIB_DIR/components/DarkRegisterForm/DarkRegisterForm.vue" "$TARGET_DIR/components/"
cp "$LIB_DIR/components/NeoTokyoGrid/NeoTokyoGrid.vue" "$TARGET_DIR/components/"

# Copiar configuración de Supabase
cp "$LIB_DIR/supabase.ts" "$TARGET_DIR/"

# Corregir automáticamente las rutas de importación de supabase para la estructura de Laravel
sed -i 's|from "../../supabase"|from "../supabase"|g' "$TARGET_DIR/components/DarkRegisterForm.vue"
sed -i 's|from "../../supabase"|from "../supabase"|g' "$TARGET_DIR/components/DarkLoginForm.vue"

echo "✅ ¡Sincronización completada y rutas corregidas con éxito!"
