# Universal Subtitle Translator

A modern, web-based subtitle translator that allows you to upload a single subtitle file and translate it to multiple languages using Google Translate's free API.

## Features

- 🌐 **Multi-language Support**: Translate subtitles to 100+ languages supported by Google Translate
- 📁 **Single File Upload**: Upload one subtitle file and translate it to multiple languages
- 🎯 **Smart Language Selection**: Choose from all available languages or select popular ones
- 📦 **Batch Translation**: Translate to multiple languages simultaneously
- 📥 **ZIP Download**: Download all translated subtitles as a single ZIP file
- 🎨 **Modern UI**: Beautiful, responsive interface with drag-and-drop support
- ⚡ **Real-time Progress**: Track translation progress with visual indicators

## Supported Formats

- **SRT** (SubRip)
- **VTT** (WebVTT) 
- **ASS** (Advanced SubStation Alpha)
- **SSA** (SubStation Alpha)

## Requirements

- PHP 7.4 or higher
- ZIP Extension (enabled)
- File Upload permissions
- Internet connection (for Google Translate)

## Installation

1. **Download/Clone** the files to your web server
2. **Set permissions** for the `uploads/` directory (755)
3. **Ensure PHP extensions** are enabled:
   - `zip`
   - `fileinfo`
   - `mbstring`

## File Structure

```
├── index.html              # Main interface
├── genmulti.php           # Subtitle file generation
├── downloadall.php        # ZIP creation and download
├── uploads/               # Temporary upload directory
├── vendor/                # Subtitle library
│   └── mantas-done/
│       └── subtitles/
│           └── src/
│               └── Subtitles.php
├── .htaccess             # Apache configuration
└── README.md             # This file
```

## Usage

1. **Upload a subtitle file** using drag-and-drop or click to browse
2. **Select target languages** from the language grid
3. **Click "Start Translation"** to begin the process
4. **Monitor progress** as each language is translated
5. **Download all translations** as a ZIP file when complete

## Language Support

The translator supports all languages available in Google Translate's free version, including:

- **Popular Languages**: English, Spanish, French, German, Chinese, Japanese, Korean, etc.
- **European Languages**: Italian, Portuguese, Russian, Dutch, Swedish, Norwegian, etc.
- **Asian Languages**: Hindi, Thai, Vietnamese, Indonesian, Arabic, etc.
- **Other Languages**: Hebrew, Turkish, Polish, Greek, and many more

## Technical Details

### How It Works

1. **File Parsing**: The uploaded subtitle file is parsed and converted to a standardized format
2. **Translation**: Each subtitle text is translated using Google Translate's web interface
3. **File Generation**: Translated content is converted back to subtitle format
4. **Packaging**: All translated files are packaged into a ZIP archive
5. **Download**: The ZIP file is served to the user for download

### Security Features

- **File validation**: Only subtitle files are accepted
- **Size limits**: Configurable file size restrictions
- **Path validation**: Prevents directory traversal attacks
- **Automatic cleanup**: Temporary files are removed after download

### Performance Optimizations

- **Batch processing**: Multiple languages translated simultaneously
- **Progressive loading**: Real-time progress updates
- **Memory efficient**: Large files processed in chunks
- **Caching**: Reduced API calls through smart caching

## Configuration

### File Upload Limits

Edit `.htaccess` or PHP configuration to adjust:

```apache
php_value upload_max_filesize 50M
php_value post_max_size 50M
php_value max_execution_time 300
```

### Language Selection

Modify the `languages` array in `index.html` to customize available languages.

## Troubleshooting

### Common Issues

1. **Upload fails**: Check directory permissions for `uploads/`
2. **Translation errors**: Verify internet connection and Google Translate availability
3. **Download fails**: Ensure ZIP extension is enabled in PHP
4. **File size too large**: Increase PHP upload limits

### Error Messages

- **"Invalid file type"**: Upload only supported subtitle formats
- **"Translation failed"**: Check internet connection or try again later
- **"No valid files found"**: Ensure translation completed successfully

## Browser Compatibility

- ✅ Chrome 80+
- ✅ Firefox 75+
- ✅ Safari 13+
- ✅ Edge 80+

## License

This project is open-source and available under the MIT License.

## Contributing

Feel free to submit issues, feature requests, or pull requests to improve this tool.

## Changelog

### v1.0.0
- Initial release
- Support for SRT, VTT, ASS, SSA formats
- 100+ language support
- ZIP download functionality
- Modern responsive UI