<?php
class EmailHelper
{
    /**
     * Mô phỏng gửi Email bằng cách ghi nội dung ra file HTML
     *
     * @param string $to Địa chỉ nhận
     * @param string $subject Tiêu đề
     * @param string $body Nội dung email (HTML)
     * @return string Trả về đường dẫn file HTML đã lưu để test
     */
    public static function send($to, $subject, $body)
    {
        $dir = 'uploads/emails/';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        // Tên file unique
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $to) . '.html';
        $filePath = $dir . $fileName;

        // Nội dung trang email giả lập
        $htmlContent = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Email Simulation: " . htmlspecialchars($subject) . "</title>
            <style>
                body { font-family: Arial, sans-serif; background-color: #f4f4f5; padding: 20px; color: #333; }
                .email-container { max-width: 600px; margin: 0 auto; background: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
                .email-header { background: #10b981; color: #fff; padding: 20px; text-align: center; }
                .email-meta { background: #f8f9fa; padding: 12px 20px; border-bottom: 1px solid #eee; font-size: 14px; color: #666; }
                .email-body { padding: 30px 20px; line-height: 1.6; }
                .email-footer { background: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #999; border-top: 1px solid #eee; }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='email-header'>
                    <h2 style='margin:0;'>📬 Email Giả Lập Hệ Thống</h2>
                </div>
                <div class='email-meta'>
                    <strong>Gửi đến:</strong> " . htmlspecialchars($to) . "<br>
                    <strong>Tiêu đề:</strong> " . htmlspecialchars($subject) . "<br>
                    <strong>Thời gian:</strong> " . date('d/m/Y H:i:s') . "
                </div>
                <div class='email-body'>
                    " . $body . "
                </div>
                <div class='email-footer'>
                    Đây là email giả lập được lưu trữ phục vụ cho quá trình kiểm thử / chấm bài.
                </div>
            </div>
        </body>
        </html>
        ";

        file_put_contents($filePath, $htmlContent);

        // Lưu đường dẫn file email mới gửi vào session để controller có thể hiển thị link nhấp chuột nhanh
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['last_sent_email'] = '/webbanhang/' . $filePath;

        return $filePath;
    }
}
?>
