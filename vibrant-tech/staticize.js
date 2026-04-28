const fs = require('fs');
const path = require('path');

const baseDir = 'c:/Users/Himanshu/Downloads/vibrant-tech/vibrant-tech';

function resolveIncludes(content, currentDir) {
    const includeRegex = /<\?php\s+(?:include|require)(?:_once)?\s*\(?\s*['"](.*?)['"]\s*\)?\s*;\s*\?>/g;
    
    let newContent = content;
    let match;
    
    while (true) {
        match = includeRegex.exec(newContent);
        if (!match) break;
        
        const includeFile = match[1];
        const includePath = path.resolve(currentDir, includeFile);
        
        if (fs.existsSync(includePath)) {
            let includeContent = fs.readFileSync(includePath, 'utf-8');
            includeContent = resolveIncludes(includeContent, path.dirname(includePath));
            newContent = newContent.replace(match[0], includeContent);
        } else {
            // Special case for database.php - just remove it as we don't have a DB
            if (includeFile.includes('database.php')) {
                newContent = newContent.replace(match[0], '<!-- Removed database connection -->');
            } else {
                newContent = newContent.replace(match[0], `<!-- Include not found: ${includeFile} -->`);
            }
        }
        includeRegex.lastIndex = 0;
    }
    return newContent;
}

function processFile(filePath) {
    console.log(`Processing: ${filePath}`);
    let content = fs.readFileSync(filePath, 'utf-8');
    
    content = resolveIncludes(content, path.dirname(filePath));
    
    // Replace .php with .html in links
    content = content.replace(/\.php(["'\/])/g, '.html$1');
    content = content.replace(/\.php\?/g, '.html?');
    
    // Fix image extensions for resources (webp instead of jpg/png)
    content = content.replace(/images\/resources\/(.*?)\.(?:jpg|png)/g, 'images/resources/$1.webp');
    
    // Fix missing loading image (dots.png exists, img-loading.png does not)
    content = content.replace(/images\/img-loading\.png/g, 'images/dots.png');
    
    // Remove missing font-icon.css to avoid 404
    content = content.replace(/<link rel="stylesheet" href="fonts\/font-icon\.css" \/>/g, '<!-- Removed missing font-icon.css -->');

    // Clean up remaining PHP tags
    content = content.replace(/<\?php[\s\S]*?\?>/g, '');
    content = content.replace(/<\?=[\s\S]*?\?>/g, '');

    const fileName = path.basename(filePath);
    const newFileName = fileName.replace(/\.php$/, '.html');
    const newPath = path.join(baseDir, newFileName);
    
    fs.writeFileSync(newPath, content);
}

const files = fs.readdirSync(baseDir);
files.forEach(file => {
    if (file.endsWith('.php')) {
        if (['contact-form-handler.php', 'database.php'].includes(file)) return;
        processFile(path.join(baseDir, file));
    }
});

console.log('Static conversion complete and polished.');
