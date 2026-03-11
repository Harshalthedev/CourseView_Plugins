<?php
$THEME->name = 'coursecatelogue';
$THEME->sheets = []; // Matches style/custom.css
$THEME->parents = ['boost'];
$THEME->enable_dock = false;
$THEME->additional_html_head_callback = 'theme_coursecatelogue_before_standard_html_head';
// This ensures Moodle treats your theme as a full child of Boost
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->dockable = false;
$THEME->precompiledcsscallback = 'theme_coursecatalogue_get_precompiled_css';
