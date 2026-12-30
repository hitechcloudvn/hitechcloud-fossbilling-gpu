<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Cloud GPU cho FOSSBilling"></p>

# Showcase: HiTechCloud Cloud GPU cho FOSSBilling

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Loại sản phẩm FOSSBilling giao Cloud GPU của HiTechCloud khi kích hoạt đơn.

Tải về: [PowerPoint](hitechcloud-fossbilling-gpu-vi.pptx) · [PDF](hitechcloud-fossbilling-gpu-vi.pdf)

## Đưa GPU vào bảng giá của chính bạn

| Trước đây | Với dự án này |
| --- | --- |
| Nhân viên đặt GPU bằng tay sau khi khách trả tiền | Bước kích hoạt tự đặt đơn và trả bằng số dư của bạn |
| Thanh toán lỗi dễ thành đặt trùng đơn | Chạy lại chỉ trả hoá đơn còn mở, không đặt lần hai |
| Khách phải gửi ticket để khởi động lại máy GPU | Nút bật, tắt, khởi động lại ở trang khách FOSSBilling |

## Module FOSSBilling làm được gì

<img src="images/features-vi.png" alt="Đặt đơn khi kích hoạt; Bật tắt máy GPU; Gia hạn; Nhập sản phẩm; Tạm ngưng thật; Huỷ và xoá">

## Từ hoá đơn đã trả đến GPU chạy được

<img src="images/flow-vi.png" alt="Kích hoạt đơn → Gửi đơn → Trả bằng số dư → Bàn giao GPU">

## Bên trong module FOSSBilling

| Thành phần | Nhiệm vụ |
| --- | --- |
| Service.php | Lớp loại sản phẩm, dựa trên BaseService của lõi |
| Api/Admin.php | Kiểm tra kết nối, nhập sản phẩm, thông tin, thao tác, đổi gói |
| Api/Client.php | Thông tin và thao tác; khách chỉ truy cập được đơn của mình |
| templates/ | Trang Twig cho cài đặt, cấu hình sản phẩm, trang quản trị và trang khách |
| manifest.json | Tên, phiên bản và yêu cầu của extension |

## Cài lên FOSSBilling

1. Giải nén zip phát hành vào modules/
2. Kích hoạt HiTechCloud Cloud GPU trong Extensions
3. Đặt OTE sandbox, token, markup rồi bấm Test connection
4. Nhập sản phẩm, soát lại rồi bật những gì bạn bán

```bash
cd /path/to/fossbilling
unzip hitechcloud-fossbilling-gpu-vX.Y.Z.zip \
  -d modules/

# Admin > Extensions > activate
#   HiTechCloud Cloud GPU
# module settings: OTE sandbox, token, markup
# Test connection, then Import products
```

## Cần kiểm tra trước khi bán

- **Chưa cài thử vào FOSSBilling.** Lời gọi API đã chạy trên OTE. Module Cloud Server sinh từ cùng lõi đã thử trên FOSSBilling 0.8.9
- **Yêu cầu.** FOSSBilling 0.8.x, PHP 8.3+, tài khoản HiTechCloud có token cá nhân và đủ số dư
- **Đổi gói qua API.** FOSSBilling không có hook nâng cấp: gọi phương thức change_package trong admin API của module
- **OTE chưa mô phỏng máy ảo.** Lệnh tạm ngưng nhận 501 ote_not_simulated và được báo là lỗi; chưa kiểm trên production

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-fossbilling-gpu-vi.pdf)
