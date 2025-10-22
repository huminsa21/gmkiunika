<?php

if (!function_exists('formatPoetry')) {
    /**
     * Format poetry content with proper line breaks and stanzas
     * 
     * @param string $content Raw poetry content
     * @return string Formatted HTML poetry
     */
    function formatPoetry($content)
    {
        // Remove existing HTML tags untuk clean formatting
        $content = strip_tags($content, '<strong><em><b><i>');
        
        // Split by double line breaks (stanza separator)
        $stanzas = preg_split('/\n\s*\n/', trim($content));
        
        $output = '';
        
        foreach ($stanzas as $stanza) {
            $output .= '<div class="poetry-stanza">';
            
            // Split stanza into lines
            $lines = explode("\n", trim($stanza));
            
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    // Optional: Limit words per line (max 12 words)
                    $words = explode(' ', $line);
                    if (count($words) > 12) {
                        // Split into multiple lines if too long
                        $chunks = array_chunk($words, 10);
                        foreach ($chunks as $chunk) {
                            $output .= '<span class="poetry-line">' . implode(' ', $chunk) . '</span>';
                        }
                    } else {
                        $output .= '<span class="poetry-line">' . htmlspecialchars($line) . '</span>';
                    }
                }
            }
            
            $output .= '</div>';
        }
        
        return $output;
    }
}

if (!function_exists('formatCerpen')) {
    /**
     * Format cerpen (short story) content with proper paragraph breaks
     * 
     * @param string $content Raw cerpen content
     * @return string Formatted HTML cerpen
     */
    function formatCerpen($content)
    {
        // Preserve some HTML tags
        $content = strip_tags($content, '<strong><em><b><i><br>');
        
        // Replace <br> with newlines for processing
        $content = str_replace(['<br>', '<br/>', '<br />'], "\n", $content);
        
        // Split by double line breaks (paragraph separator)
        $paragraphs = preg_split('/\n\s*\n/', trim($content));
        
        $output = '';
        
        foreach ($paragraphs as $index => $paragraph) {
            $paragraph = trim($paragraph);
            
            if (empty($paragraph)) {
                continue;
            }
            
            // Check for special markers
            if (preg_match('/^(Bab|Chapter|Bagian)\s+\d+/i', $paragraph)) {
                // Chapter title
                $output .= '<div class="cerpen-chapter">' . htmlspecialchars($paragraph) . '</div>';
            } elseif ($paragraph === '***' || $paragraph === '* * *') {
                // Section separator
                $output .= '<div class="cerpen-separator">* * *</div>';
            } elseif (preg_match('/^[""](.+)[""]$/s', $paragraph)) {
                // Dialog block
                $output .= '<div class="cerpen-dialog">' . nl2br(htmlspecialchars($paragraph)) . '</div>';
            } elseif (stripos($paragraph, 'Tamat') === 0 || stripos($paragraph, 'The End') === 0) {
                // Ending marker
                $output .= '<div class="cerpen-ending">' . htmlspecialchars($paragraph) . '</div>';
            } else {
                // Regular paragraph
                $output .= '<p class="cerpen-paragraph">' . nl2br(htmlspecialchars($paragraph)) . '</p>';
            }
        }
        
        return $output;
    }
}

if (!function_exists('sanitizePoetryInput')) {
    /**
     * Sanitize poetry input while preserving line breaks
     * 
     * @param string $input Raw input
     * @return string Sanitized content
     */
    function sanitizePoetryInput($input)
    {
        // Preserve line breaks
        $input = str_replace(["\r\n", "\r"], "\n", $input);
        
        // Remove dangerous HTML but keep basic formatting
        $input = strip_tags($input, '<strong><em><b><i>');
        
        return trim($input);
    }
}

if (!function_exists('estimateReadingTime')) {
    /**
     * Estimate reading time for content
     * 
     * @param string $content Text content
     * @param int $wpm Words per minute (default 200)
     * @return string Formatted reading time
     */
    function estimateReadingTime($content, $wpm = 200)
    {
        $word_count = str_word_count(strip_tags($content));
        $minutes = ceil($word_count / $wpm);
        
        if ($minutes < 1) {
            return '< 1 menit';
        } elseif ($minutes == 1) {
            return '1 menit';
        } else {
            return $minutes . ' menit';
        }
    }
}
