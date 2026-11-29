/**
 * Downscale very large phone photos in the browser before upload.
 * Saves mobile data and keeps uploads under the server size limit.
 * The server still validates and re-encodes everything; this is only UX.
 */
const MAX_CLIENT_EDGE = 2560;
const SHRINK_ABOVE_BYTES = 3 * 1024 * 1024;

export default async function shrinkImage(file) {
    if (file.size <= SHRINK_ABOVE_BYTES || !('createImageBitmap' in window)) return file;
    try {
        const bitmap = await createImageBitmap(file); // applies EXIF orientation
        const scale = Math.min(1, MAX_CLIENT_EDGE / Math.max(bitmap.width, bitmap.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(bitmap.width * scale);
        canvas.height = Math.round(bitmap.height * scale);
        canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
        bitmap.close?.();
        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.9));
        return blob ? new File([blob], file.name.replace(/\.\w+$/, '.jpg'), { type: 'image/jpeg' }) : file;
    } catch {
        return file;
    }
}
