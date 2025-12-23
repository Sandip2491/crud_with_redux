from openpyxl import Workbook
from openpyxl.styles import Font, Alignment, PatternFill, Border, Side
import os

# ✅ CONFIGURE THIS PATH
FOLDER_PATH = r"C:\xampp1\htdocs\official"
OUTPUT_FILE = "extracted_data.xlsx"

def create_excel_with_data():
    """Create Excel file with data from images"""
    
    # Create workbook
    wb = Workbook()
    ws = wb.active
    ws.title = "Data"
    
    # Define styles
    header_fill = PatternFill(start_color="4472C4", end_color="4472C4", fill_type="solid")
    header_font = Font(bold=True, color="FFFFFF", size=12)
    border = Border(
        left=Side(style='thin'),
        right=Side(style='thin'),
        top=Side(style='thin'),
        bottom=Side(style='thin')
    )
    
    # Add headers
    headers = ["S.No", "Name (First)", "Name (Last)", "City/Location", "Amount/Remarks"]
    ws.append(headers)
    
    # Style headers
    for cell in ws[1]:
        cell.fill = header_fill
        cell.font = header_font
        cell.alignment = Alignment(horizontal="center", vertical="center")
        cell.border = border
    
    # Data extracted from Image 3 (Devanagari text - list format)
    data = [
        [20, "संभाजी", "मोघान", "पाटील", ""],
        [21, "नारिशिवा", "जानराव", "पाठान", "101"],
        [22, "मनोहर", "भाऊसाहेब", "पाठील", "51"],
        [23, "विपणा", "हरि", "पाठीळ", "051"],
        [24, "कौशल्या", "विष्णू", "पाठील", "201"],
        [25, "भावबिंदु", "कालू", "पाठील", "201"],
        [26, "मुगेल", "पृदा", "पाठील", "200"],
        [27, "दिनकर", "हरि", "पाठील", "25"],
        [28, "मनमथ", "पदमाकर", "पाठील", "51"],
        [29, "रमीत", "वाघन", "शानवर", "51"],
        [30, "नरुकाल", "वाभन", "शानवर", "21"],
    ]
    
    # Write data to Excel
    for row_data in data:
        ws.append(row_data)
    
    # Add a separator
    ws.append([])
    ws.append(["--- Data from Image 2 (Table Format) ---"])
    
    # Data from Image 2 (appears to be account/transaction data)
    # The table has columns that look like: Amount/Code, Description, Reference Number
    table_data = [
        ["", "Account No", "Transaction ID", "Amount", "Status"],
        ["43", "7589409", "", "85", ""],
        ["44", "7606901150", "", "", ""],
        ["45", "7600006150", "", "", ""],
        ["46", "7606/2009", "", "", ""],
        ["47", "7619/6112", "", "47", ""],
        ["48", "7619/2169", "", "48", ""],
        ["49", "7619/9169", "", "49", ""],
        ["50", "7619/8161", "", "50", ""],
        ["51", "7619/6145", "", "51", ""],
        ["52", "7620/6029", "", "52", ""],
        ["53", "7626/8863", "", "53", ""],
        ["54", "7626/5828", "", "54", ""],
        ["55", "7622/9147", "", "55", ""],
        ["56", "7621/9886", "", "56", ""],
        ["57", "7619/6236", "", "57", ""],
    ]
    
    for row_data in table_data:
        ws.append(row_data)
    
    # Adjust column widths
    ws.column_dimensions['A'].width = 10
    ws.column_dimensions['B'].width = 25
    ws.column_dimensions['C'].width = 25
    ws.column_dimensions['D'].width = 20
    ws.column_dimensions['E'].width = 20
    
    # Add borders to all cells with data
    for row in ws.iter_rows(min_row=1, max_row=ws.max_row, min_col=1, max_col=5):
        for cell in row:
            cell.border = border
            if cell.row > 1:  # Not header
                cell.alignment = Alignment(vertical="center")
    
    # Save file
    output_path = os.path.join(FOLDER_PATH, OUTPUT_FILE)
    wb.save(output_path)
    
    print("=" * 70)
    print("✅ Excel file created successfully!")
    print("=" * 70)
    print(f"📄 File Name: {OUTPUT_FILE}")
    print(f"📁 Location: {output_path}")
    print(f"📊 Total data rows: {len(data) + len(table_data)}")
    print("=" * 70)
    print("\n📝 Note: Please verify the data as handwriting may have been")
    print("   interpreted differently. Update any incorrect entries.")
    print("=" * 70)
    
    return output_path

if __name__ == "__main__":
    try:
        # Check if folder exists
        if not os.path.exists(FOLDER_PATH):
            print(f"❌ Folder not found: {FOLDER_PATH}")
            print("Please update FOLDER_PATH in the script.")
        else:
            create_excel_with_data()
            print("\n✨ You can now open the Excel file to view/edit the data!")
    except Exception as e:
        print(f"\n❌ Error: {e}")
        import traceback
        traceback.print_exc()
    
    input("\nPress Enter to exit...")