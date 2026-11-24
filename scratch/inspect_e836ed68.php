<?php
$im = imagecreatefromjpeg("C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490212482_e836ed68.jpg");

// Let's crop key areas and describe them:
// 1. Sidebar Brand
// 2. Sidebar active button
// 3. Welcome banner
// 4. KPI cards
// 5. Activity Table
// 6. Right Promo card

echo "Inspecting e836ed68...\n";

// Check table bottom:
// Row 1: Y around 275
// Row 2: Y around 325
// Row 3: Y around 370
// Row 4: Y around 415
// Row 5: Y around 460
// Image height is 480.
// At Y=460-480, row 5 text "Aljibe (Captación Cruda)..." is visible, but the bottom border of row 5 is cut off by the window edge!
// And the footer is cut off!

// Check right promo card:
// Title "MicroStock CEFA" is at Y=225
// Subtitle "Innovación y control en laboratorios" is at Y=245
// Button "Ver Reportes ->" is at Y=275
// Flask image is at Y=410 to 480, but only the top part is visible, bottom of flask is cut off!

echo "Done.\n";
