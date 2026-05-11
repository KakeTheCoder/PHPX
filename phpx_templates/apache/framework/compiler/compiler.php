<?php
/*
Framework\Compiler
*/
namespace Framework\Compiler;
class Compiler{
    public function compileTags($content){
        $tagPattern = '/\{\{(.*?)\}\}|@use\(\'(.*?)\'\)(.*?)@enduse\(\'(.*?)\'\)/s';
        $callback = function($matches) {
            if (!empty($matches[1])) {
                $innerContent = trim($matches[1]);
                if (preg_match("/asset\('(.*?)'\)/", $innerContent, $assetMatches)) {
                    return '/static/' . $assetMatches[1];
                }
                return $innerContent;
            }
            if (!empty($matches[2]) && !empty($matches[3]) && !empty($matches[4])) {
                $templatePath = trim($matches[2]);
                $innerContent = trim($matches[3]);
                $templateContent = $this->loadTemplate($templatePath);
                $templateContent = $this->compileTemplate($templateContent);

                $innerContent = preg_replace_callback('/\{\{(.*?)\}\}|@title\(\'(.*?)\'\)|@style\(\'(.*?)\'\)/s', function($innerMatches) use ($templatePath, &$templateContent) {
                    if (!empty($innerMatches[1])) {
                    $innerTagContent = trim($innerMatches[1]);
                    if (preg_match("/asset\('(.*?)'\)/", $innerTagContent, $assetMatches)) {
                        return 'static/' . $assetMatches[1];
                    }
                    return $innerMatches[0];
                }
                if(!empty($innerMatches[2])) {
                    $titleContent = trim($innerMatches[2]);
                    $templateContent = preg_replace('/<title>.*<\/title>/', "<title>{$titleContent}</title>", $templateContent);
                }
                if(!empty($innerMatches[3])) {
                    $styleHref = trim($innerMatches[3]);
                    $linkTag = "<link rel='stylesheet' href='static/{$styleHref}'>";
                    $templateContent = preg_replace('/<\/head>/', "{$linkTag}\n</head>", $templateContent);
                }
                }, $innerContent);

                return str_replace("@show('content')", $innerContent, $templateContent);
            }
        };
        return preg_replace_callback($tagPattern, $callback, $content);
    }
    private function compileTemplate($templateContent) {
        $tagPattern = '/\{\{(.*?)\}\}/s';
    
        $CompiledTemplateContent = preg_replace_callback($tagPattern, function($matches) {
            if (!empty($matches[1])) {
                $innerContent = trim($matches[1]);
                if (preg_match("/asset\('(.*?)'\)/", $innerContent, $assetMatches)) {
                    return '/static/' . $assetMatches[1];
                }
                return $innerContent;
            }
            return $matches[0];
        }, $templateContent);
    
        return $CompiledTemplateContent;
    }
    private function loadTemplate($templatePath){
        $templateFile = TEMPLATES_DIR . $templatePath . '.php';
        if (file_exists($templateFile)) {
            ob_start();
            include $templateFile;

            return ob_get_clean();
        }else{
            return "!! error when loading the template !!";
        }
    }
}