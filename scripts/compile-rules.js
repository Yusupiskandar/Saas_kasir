const fs = require('fs');
const path = require('path');

const rootDir = path.join(__dirname, '..');
const cursorRulesPath = path.join(rootDir, '.cursorrules');
const rulesDir = path.join(rootDir, '.cursor', 'rules');
const outputPath = path.join(rootDir, 'claude_custom_instructions.md');

function compile() {
  console.log('Compiling senior developer skills framework...');
  let combinedContent = '';

  // 1. Add Header
  combinedContent += `# Custom Instructions for Claude Projects\n\n`;
  combinedContent += `> This file was automatically compiled from the developer skills framework. It contains the central instructions and the 21 engineering skills.\n\n---\n\n`;

  // 2. Read central .cursorrules
  if (fs.existsSync(cursorRulesPath)) {
    combinedContent += `## Central Instructions & Slash Commands\n\n`;
    combinedContent += fs.readFileSync(cursorRulesPath, 'utf8');
    combinedContent += `\n\n---\n\n`;
  } else {
    console.warn('.cursorrules file not found!');
  }

  combinedContent += `## Engineering Skills & Guidelines\n\n`;

  // 3. Read rules folder
  if (fs.existsSync(rulesDir)) {
    const files = fs.readdirSync(rulesDir)
      .filter(file => file.endsWith('.mdc'))
      .sort((a, b) => {
        const numA = parseInt(a.split('-')[0], 10);
        const numB = parseInt(b.split('-')[0], 10);
        return numA - numB;
      });

    if (files.length === 0) {
      console.warn('No .mdc files found in .cursor/rules/');
    }

    files.forEach(file => {
      const filePath = path.join(rulesDir, file);
      let content = fs.readFileSync(filePath, 'utf8');

      // Strip frontmatter if present
      if (content.startsWith('---')) {
        const parts = content.split('---');
        if (parts.length >= 3) {
          // Remove frontmatter section
          content = parts.slice(2).join('---').trim();
        }
      }

      combinedContent += `### Rule: ${file.replace('.mdc', '')}\n\n`;
      combinedContent += content;
      combinedContent += `\n\n---\n\n`;
    });
  } else {
    console.warn('.cursor/rules/ directory not found!');
  }

  // Remove final extra divider
  if (combinedContent.endsWith('\n\n---\n\n')) {
    combinedContent = combinedContent.slice(0, -9);
  }

  fs.writeFileSync(outputPath, combinedContent, 'utf8');
  console.log(`Successfully compiled rules into: ${outputPath}`);
}

compile();
